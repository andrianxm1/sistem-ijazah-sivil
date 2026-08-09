<?php

namespace App\Http\Controllers;

use App\Models\SivilNinaRegistry;
use App\Models\VerifikasiLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class VerifikasiController extends Controller
{
    /**
     * Landing page — form input NINA
     */
    public function index(Request $request)
    {
        if ($request->has('nina') && $request->has('nama')) {
            // Auto-verifikasi dari parameter query
            $req = new Request([
                'search_type' => 'ijazah',
                'nina' => $request->input('nina'),
                'nama' => $request->input('nama'),
            ]);
            // Set method to POST so validation works
            $req->setMethod('POST');
            return $this->verify($req);
        }
        return view('verifikasi.index');
    }

    /**
     * Proses verifikasi NINA — dual validation
     */
    public function verify(Request $request)
    {
        $request->validate([
            'search_type' => 'required|in:ijazah,nim',
            'nama' => 'required_if:search_type,ijazah',
            'nina' => 'required_if:search_type,ijazah',
            'nim' => 'required_if:search_type,nim',
            'tanggal_lahir' => 'required_if:search_type,nim|date',
        ]);

        $searchType = $request->input('search_type');

        // === 1. Verifikasi SIVIL (cek registry lokal) ===
        $registry = null;
        if ($searchType === 'ijazah') {
            $searchValue = trim($request->input('nina'));
            // Cari berdasarkan NINA dan nama (case-insensitive & loose match)
            $registry = SivilNinaRegistry::where('nina', $searchValue)
                ->where('nama_mahasiswa', 'LIKE', '%' . trim($request->input('nama')) . '%')
                ->orderBy('id', 'desc')->first();
        } else {
            $searchValue = trim($request->input('nim'));
            // Cari berdasarkan NIM
            $registry = SivilNinaRegistry::where('nim', $searchValue)
                ->orderBy('id', 'desc')->first();
        }
        
        $sivilValid = false;
        $sivilStatus = 'not_found';
        $sivilData = null;
        $ninaToVerify = null;

        if ($registry) {
            // Optional: If search_type is 'nim', we can also check if tanggal_lahir matches using PDDikti, 
            // but for simplicity and since mock PDDikti is available, let's query it.
            $tanggalLahirValid = true;
            if ($searchType === 'nim') {
                try {
                    $pddiktiUrl = env('PDDIKTI_API_URL', 'http://kementerian:8000/api');
                    $response = Http::timeout(10)->get("{$pddiktiUrl}/pddikti/mahasiswa/{$searchValue}");
                    if ($response->successful()) {
                        $resData = $response->json();
                        if ($resData['success'] && isset($resData['data'])) {
                            $mhs = $resData['data'];
                            // Validate tanggal_lahir
                            $inputDate = \Carbon\Carbon::parse($request->input('tanggal_lahir'))->format('Y-m-d');
                            $mhsDate = \Carbon\Carbon::parse($mhs['tanggal_lahir'])->format('Y-m-d');
                            if ($inputDate !== $mhsDate) {
                                $tanggalLahirValid = false;
                            }
                        }
                    }
                } catch (\Exception $e) {
                    // Ignore PDDikti error, assume valid if not reachable
                }
            }

            if ($tanggalLahirValid) {
                $ninaToVerify = $registry->nina; // Use the found NINA for blockchain verification
                if ($registry->status === 'aktif') {
                    $sivilValid = true;
                    $sivilStatus = 'found';
                } else {
                    $sivilValid = false;
                    $sivilStatus = 'revoked';
                }
                // Always set data if registry is found
                $sivilData = [
                    'nina' => $registry->nina,
                    'nim' => $registry->nim,
                    'nama_mahasiswa' => $registry->nama_mahasiswa,
                    'perguruan_tinggi' => $registry->perguruan_tinggi,
                    'program_studi' => $registry->program_studi,
                    'jenjang' => $registry->jenjang,
                    'tanggal_lulus' => $registry->tanggal_lulus?->format('d M Y'),
                    'issued_at' => $registry->issued_at?->format('d M Y H:i'),
                    'academic_status' => 'Lulus',
                ];
            } else {
                return back()->withErrors(['tanggal_lahir' => 'Tanggal Lahir tidak cocok dengan data kementerian.']);
            }
        } else {
            // Not found in SIVIL Registry. If searched by NIM, try querying PDDikti to get academic status (aktif, cuti, dll)
            if ($searchType === 'nim') {
                try {
                    $pddiktiUrl = env('PDDIKTI_API_URL', 'http://kementerian:8000/api');
                    $response = Http::timeout(10)->get("{$pddiktiUrl}/pddikti/mahasiswa/{$searchValue}");
                    
                    if ($response->successful()) {
                        $resData = $response->json();
                        if ($resData['success'] && isset($resData['data'])) {
                            $mhs = $resData['data'];
                            
                            // Validate tanggal_lahir
                            $inputDate = \Carbon\Carbon::parse($request->input('tanggal_lahir'))->format('Y-m-d');
                            $mhsDate = \Carbon\Carbon::parse($mhs['tanggal_lahir'])->format('Y-m-d');
                            
                            if ($inputDate === $mhsDate) {
                                $sivilStatus = 'academic_only';
                                // Note: sivilValid stays false because they don't have a verified Ijazah
                                $sivilData = [
                                    'nina' => null,
                                    'nim' => $mhs['nim'],
                                    'nama_mahasiswa' => $mhs['nama'],
                                    'perguruan_tinggi' => $mhs['perguruan_tinggi'],
                                    'program_studi' => $mhs['program_studi'],
                                    'jenjang' => $mhs['jenjang'],
                                    'tanggal_lulus' => null,
                                    'issued_at' => null,
                                    'academic_status' => ucfirst($mhs['status'] ?? 'Aktif'),
                                ];
                            } else {
                                return back()->withErrors(['tanggal_lahir' => 'Tanggal Lahir tidak cocok dengan data kementerian.']);
                            }
                        }
                    }
                } catch (\Exception $e) {
                    \Log::error('Gagal mengambil data PDDikti: ' . $e->getMessage());
                }
            } else if ($searchType === 'ijazah') {
                // If searched by ijazah but not found, maybe name was wrong
                $exists = SivilNinaRegistry::where('nina', $request->input('nina'))->first();
                if ($exists) {
                    return back()->withErrors(['nama' => 'Nama Pemilik Ijazah tidak cocok dengan Nomor Ijazah Nasional yang diberikan.']);
                }
            }
        }

        // === 2. Verifikasi Blockchain (Polygon Amoy) ===
        $blockchainResult = [
            'valid' => false,
            'token_id' => null,
            'owner' => null,
            'non_transferable' => null,
            'message' => 'NINA tidak ditemukan di SIVIL lokal'
        ];
        
        if ($ninaToVerify) {
            $blockchainResult = $this->verifyBlockchain($ninaToVerify);
        }

        // === 3. Hasil dual verifikasi ===
        $dualVerified = $sivilValid
            && $blockchainResult['valid']
            && ($blockchainResult['is_active'] ?? null) === true;

        // Log verifikasi
        $log = VerifikasiLog::create([
            'nina' => $ninaToVerify ?? $searchValue,
            'query_type' => $searchType,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'sivil_valid' => $sivilValid,
            'sivil_status' => $sivilStatus,
            'sivil_data' => $sivilData,
            'blockchain_valid' => $blockchainResult['valid'],
            'token_id' => $blockchainResult['token_id'],
            'owner_address' => $blockchainResult['owner'],
            'is_non_transferable' => $blockchainResult['non_transferable'],
            'blockchain_data' => $blockchainResult,
            'dual_verified' => $dualVerified,
        ]);

        return view('verifikasi.index', [
            'searchValue' => $searchValue,
            'searchType' => $searchType,
            'sivilValid' => $sivilValid,
            'sivilStatus' => $sivilStatus,
            'sivilData' => $sivilData,
            'blockchainValid' => $blockchainResult['valid'],
            'blockchainData' => $blockchainResult,
            'dualVerified' => $dualVerified,
            'logId' => $log->id,
        ]);
    }

    /**
     * Verifikasi PDF melalui API Siakad
     */
    public function verifyPdf(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:pdf|max:10240', // max 10MB
        ]);

        try {
            $file = $request->file('file');
            
            // Call Siakad API for PDF verification
            $siakadUrl = env('SIAKAD_API_URL', 'http://siakad:3000/api');
            
            $response = Http::timeout(30)
                ->attach('file', file_get_contents($file->getRealPath()), $file->getClientOriginalName())
                ->post("{$siakadUrl}/verify-pdf");

            if ($response->successful()) {
                return response()->json($response->json());
            }

            return response()->json([
                'valid' => false,
                'message' => 'Dokumen tidak ditemukan dalam database blockchain atau API error: ' . $response->body()
            ], 404);

        } catch (\Exception $e) {
            \Log::error('PDF verification error via Siakad: ' . $e->getMessage());
            return response()->json([
                'valid' => false,
                'message' => 'Gagal memverifikasi dokumen: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Verifikasi via blockchain Polygon Amoy
     * Query smart contract untuk cek token ID berdasarkan NINA
     */
    private function verifyBlockchain(string $nina): array
    {
        try {
            // Because SIVIL is an external system and doesn't hold the encryption keys for IjazahNFT v2,
            // we query the Siakad backend to get the blockchain verification status.
            $siakadUrl = env('SIAKAD_API_URL', 'http://siakad:3000/api');
            $response = Http::timeout(15)->get("{$siakadUrl}/verify-nina", [
                'nina' => $nina,
            ]);

            if ($response->successful()) {
                $result = $response->json();
                return [
                    'valid' => ($result['valid'] ?? false) === true,
                    'is_active' => $result['is_active'] ?? null,
                    'token_id' => $result['token_id'] ?? null,
                    'cid' => $result['cid'] ?? null,
                    'owner' => $result['owner'] ?? null,
                    'non_transferable' => $result['non_transferable'] ?? null,
                    'correct_owner' => $result['correct_owner'] ?? null,
                    'message' => $result['message'] ?? 'NINA tidak ditemukan di blockchain',
                    'tx_hash' => $result['txHash'] ?? null,
                    'contract_address' => $result['contract_address'] ?? null,
                    'revoke_reason' => $result['revoke_reason'] ?? null,
                    'revoke_tx_hash' => $result['revoke_tx_hash'] ?? null,
                    'revoked_at' => $result['revoked_at'] ?? null,
                ];
            }

            return [
                'valid' => false,
                'is_active' => null,
                'token_id' => null,
                'cid' => null,
                'owner' => null,
                'non_transferable' => null,
                'message' => 'Status blockchain tidak dapat diverifikasi (respons Siakad gagal)',
                'tx_hash' => null,
                'contract_address' => env('CONTRACT_ADDRESS_IJAZAH'),
                'revoke_reason' => null,
                'revoke_tx_hash' => null,
                'revoked_at' => null,
            ];
        } catch (\Exception $e) {
            \Log::error('Blockchain verification error via Siakad: ' . $e->getMessage());

            return [
                'valid' => false,
                'is_active' => null,
                'token_id' => null,
                'cid' => null,
                'owner' => null,
                'non_transferable' => null,
                'message' => 'Status blockchain tidak dapat diverifikasi (Siakad tidak tersedia)',
                'tx_hash' => null,
                'contract_address' => env('CONTRACT_ADDRESS_IJAZAH'),
                'revoke_reason' => null,
                'revoke_tx_hash' => null,
                'revoked_at' => null,
            ];
        }
    }

    /**
     * Get owner of a token via ownerOf(uint256)
     */
    private function getTokenOwner(string $rpcUrl, string $contract, int $tokenId): ?string
    {
        try {
            $selector = '0x' . substr(self::keccak256('ownerOf(uint256)'), 0, 8);
            $tokenIdHex = str_pad(dechex($tokenId), 64, '0', STR_PAD_LEFT);

            $response = Http::timeout(10)->post($rpcUrl, [
                'jsonrpc' => '2.0',
                'method' => 'eth_call',
                'params' => [
                    ['to' => $contract, 'data' => $selector . $tokenIdHex],
                    'latest',
                ],
                'id' => 2,
            ]);

            $result = $response->json();
            if (isset($result['result']) && strlen($result['result']) >= 66) {
                return '0x' . substr($result['result'], 26, 40);
            }
        } catch (\Exception $e) {
            \Log::error('getTokenOwner error: ' . $e->getMessage());
        }

        return null;
    }

    /**
     * Simple Keccak-256 hash (using PHP hash function)
     */
    private static function keccak256(string $input): string
    {
        // Use PHP's native keccak if available, otherwise fallback
        if (function_exists('keccak_hash')) {
            return keccak_hash($input, 256);
        }

        // Fallback: use known function selectors
        $knownSelectors = [
            'getIjazahByNina(string)' => 'a7f0b3d2',
            'ownerOf(uint256)' => '6352211e',
            'tokenURI(uint256)' => 'c87b56dd',
            'balanceOf(address)' => '70a08231',
        ];

        if (isset($knownSelectors[$input])) {
            return $knownSelectors[$input] . str_repeat('0', 56);
        }

        // Use SHA3/Keccak
        return hash('sha3-256', $input);
    }

    /**
     * ABI encode a string parameter
     */
    private static function encodeString(string $value): string
    {
        // Offset to string data (32 bytes)
        $offset = str_pad(dechex(32), 64, '0', STR_PAD_LEFT);

        // String length
        $length = str_pad(dechex(strlen($value)), 64, '0', STR_PAD_LEFT);

        // String data (padded to 32 bytes)
        $data = bin2hex($value);
        $paddedData = str_pad($data, (int)(ceil(strlen($data) / 64) * 64), '0', STR_PAD_RIGHT);

        return $offset . $length . $paddedData;
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PaketMst;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;

class MonitoringProductController extends Controller
{
    /**
     * Get all active products formatted for monitoring system.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        try {
            $statusFilter = $request->query('status', 'active');
            $categoryFilter = $request->query('category');
            $search = $request->query('search');
            $limit = $request->query('limit');

            $query = PaketMst::with(['kategori_r', 'subkategori_r', 'fitur_r', 'paket_dtl_r'])
                ->withCount(['transaksi_r as sold_count' => function ($q) {
                    $q->where('status', 1);
                }]);

            // Filter status
            if ($statusFilter === 'active') {
                $query->where('status', 1);
            } elseif ($statusFilter === 'inactive') {
                $query->where('status', '!=', 1);
            }

            // Filter category if provided
            if (!empty($categoryFilter)) {
                $query->whereHas('kategori_r', function ($q) use ($categoryFilter) {
                    $q->where('judul', 'like', '%' . $categoryFilter . '%');
                });
            }

            // Search filter
            if (!empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('judul', 'like', '%' . $search . '%')
                      ->orWhere('ket', 'like', '%' . $search . '%');
                });
            }

            // Ordering
            $query->orderBy('id', 'asc');

            if (!empty($limit) && is_numeric($limit)) {
                $products = $query->limit((int) $limit)->get();
            } else {
                $products = $query->get();
            }

            $formattedData = $products->map(function ($paket) {
                return $this->formatProduct($paket);
            });

            return response()->json([
                'status'  => 'success',
                'version' => '1.0',
                'data'    => $formattedData,
            ], 200);

        } catch (\Exception $e) {
            Log::error('MonitoringProductController index error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'status'  => 'error',
                'version' => '1.0',
                'message' => 'Failed to fetch monitoring product data: ' . $e->getMessage(),
                'data'    => [],
            ], 500);
        }
    }

    /**
     * Get single product detail by ID (Supports 'PROD-001', raw ID '1', or encrypted ID).
     *
     * @param  string|int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        try {
            $parsedId = $this->resolveId($id);

            $paket = PaketMst::with(['kategori_r', 'subkategori_r', 'fitur_r', 'paket_dtl_r'])
                ->withCount(['transaksi_r as sold_count' => function ($q) {
                    $q->where('status', 1);
                }])
                ->find($parsedId);

            if (!$paket) {
                return response()->json([
                    'status'  => 'error',
                    'version' => '1.0',
                    'message' => 'Product not found',
                ], 404);
            }

            return response()->json([
                'status'  => 'success',
                'version' => '1.0',
                'data'    => $this->formatProduct($paket),
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'version' => '1.0',
                'message' => 'Error retrieving product: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Format a PaketMst instance into the apispec.md contract.
     *
     * @param  \App\Models\PaketMst  $paket
     * @return array
     */
    private function formatProduct(PaketMst $paket): array
    {
        $idFormatted = 'PROD-' . str_pad($paket->id, 3, '0', STR_PAD_LEFT);
        $encryptedId = Crypt::encrypt($paket->id);

        // Price formatting
        $price = (int) $paket->harga;
        $originalPrice = $price > 0 ? (int) ($price * 2) : 2999000;
        $formattedPrice = 'Rp ' . number_format($price, 0, ',', '.');

        // Description formatting
        $rawDesc = $paket->ket ? strip_tags($paket->ket) : '';
        $cleanDesc = trim(preg_replace('/\s+/', ' ', $rawDesc));
        if (empty($cleanDesc)) {
            $cleanDesc = $paket->judul . ' - Paket latihan dan tryout online terstruktur dan komprehensif untuk persiapan UTBK SNBT.';
        }

        // Short description from features or package details
        if ($paket->fitur_r && $paket->fitur_r->count() > 0) {
            $shortDesc = $paket->fitur_r->take(3)->pluck('judul')->implode(' + ');
        } else {
            $soalCount = $paket->paket_dtl_r ? $paket->paket_dtl_r->count() : 0;
            $shortDesc = ($soalCount > 0 ? "{$soalCount} Paket Soal + " : '') . 'Video Pembahasan + Akses Tryout Online';
        }

        // Image URL
        if (!empty($paket->banner)) {
            $imageUrl = filter_var($paket->banner, FILTER_VALIDATE_URL) ? $paket->banner : asset($paket->banner);
        } else {
            $imageUrl = asset('image/global/logo.png');
        }

        // Category & Subcategory
        $catName = optional($paket->kategori_r)->judul ?? optional($paket->subkategori_r)->judul ?? 'Paket UTBK';
        $subCatName = optional($paket->subkategori_r)->judul;

        // Tags
        $tags = array_values(array_unique(array_filter([
            'UTBK',
            'SNBT',
            $catName !== 'Paket UTBK' ? $catName : null,
            $subCatName,
            'Tryout',
        ])));

        // Direct URLs
        $directUrl = url('paketdetail/' . $encryptedId);
        $checkoutUrl = url('checkout/' . $encryptedId) . '?ref=ai_bot';

        return [
            'id'                => $idFormatted,
            'title'             => $paket->judul,
            'url'               => $directUrl,
            'sold_count'        => (int) ($paket->sold_count ?? 0),
            'price'             => $price,
            'original_price'    => $originalPrice,
            'currency'          => 'IDR',
            'formatted_price'   => $formattedPrice,
            'description'       => $cleanDesc,
            'short_description' => $shortDesc,
            'image_url'         => $imageUrl,
            'checkout_url'      => $checkoutUrl,
            'category'          => $catName,
            'tags'              => $tags,
            'stock'             => 250,
            'rating'            => 4.9,
            'status'            => $paket->status == 1 ? 'active' : 'inactive',
        ];
    }

    /**
     * Resolve ID from string 'PROD-001', raw number, or encrypted string.
     *
     * @param  string|int  $id
     * @return int|null
     */
    private function resolveId($id)
    {
        if (is_numeric($id)) {
            return (int) $id;
        }

        if (preg_match('/^PROD-(\d+)$/i', $id, $matches)) {
            return (int) $matches[1];
        }

        try {
            $decrypted = Crypt::decrypt($id);
            if (is_numeric($decrypted)) {
                return (int) $decrypted;
            }
        } catch (\Exception $e) {
            // Not encrypted
        }

        return null;
    }
}

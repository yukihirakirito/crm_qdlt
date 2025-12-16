<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Fee\StudentWallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WalletController extends Controller
{
    /**
     * Get wallet balance for authenticated user
     */
    public function getBalance(Request $request)
    {
        try {
            $userLogin = $request->user_login ?? auth()->user()->user_login ?? null;
            
            if (!$userLogin) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không tìm thấy thông tin người dùng'
                ], 401);
            }

            $wallet = StudentWallet::where('user_login', $userLogin)->first();

            if (!$wallet) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không tìm thấy ví của sinh viên'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'balance' => $wallet->balance,
                    'is_locked' => $wallet->is_locked,
                    'lock_reason' => $wallet->lock_reason,
                    'user_code' => $wallet->user_code,
                    'user_login' => $wallet->user_login
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Error getting wallet balance: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi lấy thông tin ví'
            ], 500);
        }
    }

    /**
     * Get wallet balance by user code
     */
    public function getBalanceByUserCode($userCode)
    {
        try {
            $wallet = StudentWallet::where('user_code', $userCode)->first();

            if (!$wallet) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không tìm thấy ví của sinh viên'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'balance' => $wallet->balance,
                    'is_locked' => $wallet->is_locked,
                    'lock_reason' => $wallet->lock_reason,
                    'user_code' => $wallet->user_code,
                    'user_login' => $wallet->user_login
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Error getting wallet balance by user code: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi lấy thông tin ví'
            ], 500);
        }
    }

    /**
     * Get wallet info with additional details
     */
    public function getWalletInfo(Request $request)
    {
        try {
            $userLogin = $request->user_login ?? auth()->user()->user_login ?? null;
            
            if (!$userLogin) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không tìm thấy thông tin người dùng'
                ], 401);
            }

            $wallet = StudentWallet::with(['user', 'transactions' => function($query) {
                $query->orderBy('created_at', 'desc')->limit(10);
            }])->where('user_login', $userLogin)->first();

            if (!$wallet) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không tìm thấy ví của sinh viên'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'balance' => $wallet->balance,
                    'is_locked' => $wallet->is_locked,
                    'lock_reason' => $wallet->lock_reason,
                    'user_code' => $wallet->user_code,
                    'user_login' => $wallet->user_login,
                    'created_at' => $wallet->created_at,
                    'updated_at' => $wallet->updated_at,
                    'recent_transactions' => $wallet->transactions
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Error getting wallet info: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi lấy thông tin ví'
            ], 500);
        }
    }

    /**
     * Check if wallet has sufficient balance
     */
    public function checkSufficientBalance(Request $request)
    {
        try {
            $request->validate([
                'amount' => 'required|numeric|min:0',
                'user_login' => 'sometimes|string'
            ]);

            $userLogin = $request->user_login ?? auth()->user()->user_login ?? null;
            
            if (!$userLogin) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không tìm thấy thông tin người dùng'
                ], 401);
            }

            $wallet = StudentWallet::where('user_login', $userLogin)->first();

            if (!$wallet) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không tìm thấy ví của sinh viên',
                    'has_sufficient_balance' => false
                ], 404);
            }

            if ($wallet->is_locked) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ví đã bị khóa: ' . $wallet->lock_reason,
                    'has_sufficient_balance' => false
                ], 403);
            }

            $hasSufficientBalance = $wallet->balance >= $request->amount;

            return response()->json([
                'success' => true,
                'data' => [
                    'has_sufficient_balance' => $hasSufficientBalance,
                    'current_balance' => $wallet->balance,
                    'required_amount' => $request->amount,
                    'shortage' => $hasSufficientBalance ? 0 : ($request->amount - $wallet->balance)
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Error checking sufficient balance: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi kiểm tra số dư'
            ], 500);
        }
    }
}

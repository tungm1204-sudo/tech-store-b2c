<?php

namespace App\Services;

use App\Models\Order;

/**
 * Sinh Quick Link VietQR động theo số tiền và mã đơn hàng.
 * Việc xác nhận tiền về tài khoản cần webhook/API ngân hàng riêng.
 */
class VietQrService
{
    private const BANK_NAMES = [
        'MB'   => 'MB Bank (Ngân hàng Quân Đội)',
        'VCB'  => 'Vietcombank',
        'TCB'  => 'Techcombank',
        'BIDV' => 'BIDV',
        'ICB'  => 'VietinBank',
        'ACB'  => 'ACB (Á Châu)',
        'TPB'  => 'TPBank',
        'VPB'  => 'VPBank',
    ];

    public function imageUrl(Order $order): ?string
    {
        $details = $this->bankDetails($order);
        $bankId = $details['bank_id'];
        $accountNo = $details['account_no'];
        $accountName = $details['account_name'];

        if ($bankId === '' || $accountNo === '') {
            return null;
        }

        // Chỉ cho phép mã ngân hàng/tài khoản ở dạng an toàn để ghép URL.
        if (
            !preg_match('/^[A-Za-z0-9]{2,12}$/', $bankId) ||
            !preg_match('/^[0-9]{6,19}$/', $accountNo)
        ) {
            return null;
        }

        $query = [
            'amount' => $details['amount'],
            'addInfo' => $details['memo'],
        ];

        if ($accountName !== '') {
            $query['accountName'] = $accountName;
        }

        return 'https://img.vietqr.io/image/' . rawurlencode($bankId) . '-' .
            rawurlencode($accountNo) . '-compact2.svg?' . http_build_query($query);
    }

    /**
     * @return array{bank_id:string,bank_name:string,account_no:string,account_name:string,amount:int,memo:string}
     */
    public function bankDetails(Order $order): array
    {
        $bankId = strtoupper(trim((string) config('services.vietqr.bank_id')));
        $accountNo = trim((string) config('services.vietqr.account_no'));
        $accountName = trim((string) config('services.vietqr.account_name'));

        return [
            'bank_id'      => $bankId,
            'bank_name'    => self::BANK_NAMES[$bankId] ?? ($bankId !== '' ? $bankId : 'Chưa cấu hình'),
            'account_no'   => $accountNo,
            'account_name' => $accountName !== '' ? $accountName : 'TECHSTORE B2C',
            'amount'       => (int) round((float) $order->total_amount),
            'memo'         => 'TECHSTORE ' . $order->order_code,
        ];
    }

    public function isConfigured(): bool
    {
        return $this->imageUrl(new Order([
            'order_code' => 'CONFIG-CHECK',
            'total_amount' => 1,
        ])) !== null;
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\SuperAdmin\BidangController as BaseBidangController;

/**
 * Pengelolaan Bidang Magang oleh Admin (IKP).
 * Logikanya sama dengan Super Admin; hanya prefix route yang berbeda.
 */
class BidangController extends BaseBidangController
{
    protected string $prefix = 'admin';
}
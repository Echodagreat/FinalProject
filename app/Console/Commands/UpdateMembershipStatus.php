<?php

namespace App\Console\Commands;

use App\Models\Membership;
use Illuminate\Console\Command;

class UpdateMembershipStatus extends Command
{
    protected $signature   = 'memberships:update-status';
    protected $description = 'Mark expired memberships as expired';
    public function handle(): void
    {
        $count = Membership::where('status', 'active')
            ->where('end_date', '<', today())
            ->update(['status' => 'expired']);
        $this->info("Updated {$count} expired memberships.");
    }
}
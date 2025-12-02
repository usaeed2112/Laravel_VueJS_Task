<?php

namespace App\Console\Commands;

use App\Models\Loan;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class CheckOverdueLoans extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:check-overdue-loans';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $overdueLoans = Loan::whereNull('returned_at')->where('due_at', '<', Carbon::now())->get();
        foreach ($overdueLoans as $key => $loan) {
            Mail::to($loan->user->email,"Library Tracker","Your loan is overdue, Please return it as soon as possible",$loan->user->name);

        }
    }
}

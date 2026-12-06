<?php
/**
 * Monthly overview: totals, budget progress and recent transactions.
 */
class DashboardController extends Controller
{
    public function index(): void
    {
        $userId = $this->requireLogin();
        $month  = valid_month($_GET['month'] ?? null);

        $totals   = Transaction::monthTotals($userId, $month);
        $spending = Transaction::spendingByCategory($userId, $month);
        $recent   = Transaction::recent($userId, 5);

        $this->render('dashboard/index', compact('month', 'totals', 'spending', 'recent'), 'Dashboard');
    }
}

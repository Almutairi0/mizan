<?php
/**
 * Full CRUD for transactions (the main resource).
 *   index   GET   list + filters
 *   create  GET   empty form
 *   store   POST  insert
 *   edit    GET   filled form
 *   update  POST  save changes
 *   delete  POST  remove
 */
class TransactionController extends Controller
{
    public function index(): void
    {
        $userId = $this->requireLogin();
        $filters = [
            'month'       => isset($_GET['month']) && $_GET['month'] === '' ? '' : valid_month($_GET['month'] ?? null),
            'type'        => $_GET['type'] ?? '',
            'category_id' => (int)($_GET['category_id'] ?? 0),
            'q'           => trim((string)($_GET['q'] ?? '')),
        ];
        $transactions = Transaction::search($userId, $filters);
        $categories   = Category::allForUser($userId);

        $this->render('transactions/index', compact('transactions', 'categories', 'filters'), 'Transactions');
    }

    public function create(): void
    {
        $userId = $this->requireLogin();
        $txn = ['amount' => '', 'txn_date' => date('Y-m-d'), 'category_id' => (int)($_GET['category_id'] ?? 0), 'description' => ''];
        $this->form($userId, $txn, []);
    }

    public function store(): void
    {
        $userId = $this->requireLogin();
        $this->requirePost();
        [$data, $errors] = Transaction::validate($_POST, $userId);
        if ($errors) {
            $this->form($userId, $data, $errors);
            return;
        }
        Transaction::create($userId, $data);
        Flash::set('success', 'Transaction added.');
        $this->redirect('transactions', 'index', ['month' => substr($data['txn_date'], 0, 7)]);
    }

    public function edit(): void
    {
        $userId = $this->requireLogin();
        $txn = $this->findOrFail($userId, (int)($_GET['id'] ?? 0));
        $this->form($userId, $txn, []);
    }

    public function update(): void
    {
        $userId = $this->requireLogin();
        $this->requirePost();
        $id = (int)($_POST['id'] ?? 0);
        $this->findOrFail($userId, $id);

        [$data, $errors] = Transaction::validate($_POST, $userId);
        if ($errors) {
            $this->form($userId, $data + ['id' => $id], $errors);
            return;
        }
        Transaction::update($id, $userId, $data);
        Flash::set('success', 'Transaction updated.');
        $this->redirect('transactions', 'index', ['month' => substr($data['txn_date'], 0, 7)]);
    }

    public function delete(): void
    {
        $userId = $this->requireLogin();
        $this->requirePost();
        if (Transaction::delete((int)($_POST['id'] ?? 0), $userId)) {
            Flash::set('success', 'Transaction deleted.');
        } else {
            Flash::set('error', 'That transaction was not found.');
        }
        $this->redirect('transactions');
    }

    private function form(int $userId, array $txn, array $errors): void
    {
        $categories = Category::allForUser($userId);
        $isEdit = !empty($txn['id']);
        $this->render('transactions/form', compact('txn', 'errors', 'categories', 'isEdit'),
            $isEdit ? 'Edit transaction' : 'Add transaction');
    }

    private function findOrFail(int $userId, int $id): array
    {
        $txn = Transaction::find($id, $userId);
        if (!$txn) {
            Flash::set('error', 'That transaction was not found.');
            $this->redirect('transactions');
        }
        return $txn;
    }
}

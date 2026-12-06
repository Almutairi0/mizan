<?php
/**
 * CRUD for income/expense categories and their monthly budgets.
 */
class CategoryController extends Controller
{
    public function index(): void
    {
        $userId = $this->requireLogin();
        $categories = Category::allForUser($userId);
        $this->render('categories/index', compact('categories'), 'Categories');
    }

    public function create(): void
    {
        $this->requireLogin();
        $cat = ['name' => '', 'type' => 'expense', 'monthly_limit' => null];
        $this->form($cat, [], false);
    }

    public function store(): void
    {
        $userId = $this->requireLogin();
        $this->requirePost();
        [$data, $errors] = Category::validate($_POST, $userId);
        if ($errors) {
            $this->form($data, $errors, false);
            return;
        }
        Category::create($userId, $data['name'], $data['type'], $data['monthly_limit']);
        Flash::set('success', 'Category added.');
        $this->redirect('categories');
    }

    public function edit(): void
    {
        $userId = $this->requireLogin();
        $cat = $this->findOrFail($userId, (int)($_GET['id'] ?? 0));
        $this->form($cat, [], Category::transactionCount((int)$cat['id']) > 0);
    }

    public function update(): void
    {
        $userId = $this->requireLogin();
        $this->requirePost();
        $id = (int)($_POST['id'] ?? 0);
        $current = $this->findOrFail($userId, $id);
        $inUse = Category::transactionCount($id) > 0;

        // A category that already has transactions keeps its type, so past totals stay correct.
        if ($inUse) {
            $_POST['type'] = $current['type'];
        }
        [$data, $errors] = Category::validate($_POST, $userId, $id);
        if ($errors) {
            $this->form($data + ['id' => $id], $errors, $inUse);
            return;
        }
        Category::update($id, $userId, $data['name'], $data['type'], $data['monthly_limit']);
        Flash::set('success', 'Category updated.');
        $this->redirect('categories');
    }

    public function delete(): void
    {
        $userId = $this->requireLogin();
        $this->requirePost();
        $cat = $this->findOrFail($userId, (int)($_POST['id'] ?? 0));
        $count = Category::transactionCount((int)$cat['id']);
        if ($count > 0) {
            Flash::set('error', "\"{$cat['name']}\" is used by $count transaction(s). Move or delete them first.");
        } else {
            Category::delete((int)$cat['id'], $userId);
            Flash::set('success', 'Category deleted.');
        }
        $this->redirect('categories');
    }

    private function form(array $cat, array $errors, bool $typeLocked): void
    {
        $isEdit = !empty($cat['id']);
        $this->render('categories/form', compact('cat', 'errors', 'isEdit', 'typeLocked'),
            $isEdit ? 'Edit category' : 'Add category');
    }

    private function findOrFail(int $userId, int $id): array
    {
        $cat = Category::find($id, $userId);
        if (!$cat) {
            Flash::set('error', 'That category was not found.');
            $this->redirect('categories');
        }
        return $cat;
    }
}

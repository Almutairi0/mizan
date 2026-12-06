<?php
/**
 * Error pages. Not routable from the URL; App calls it directly.
 */
class ErrorController extends Controller
{
    public function notFound(): void
    {
        $this->render('errors/error', ['code' => 404, 'message' => 'That page does not exist.'], 'Page not found');
    }

    public function serverError(string $message): void
    {
        $this->render('errors/error', ['code' => 500, 'message' => $message], 'Something went wrong');
    }
}

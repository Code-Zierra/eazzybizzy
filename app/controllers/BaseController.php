<?php
/**
 * Base Controller
 * Provides common controller functionality
 */
namespace App\Controllers;

abstract class BaseController
{
    /**
     * Render a view with layout
     */
    protected function view(string $view, array $data = [], string $layout = 'main'): void
    {
        extract($data);
        $viewFile = __DIR__ . '/../views/' . $view . '.php';
        $layoutFile = __DIR__ . '/../views/layouts/' . $layout . '.php';

        if (!file_exists($viewFile)) {
            throw new \Exception("View not found: {$view}");
        }

        // Capture view content
        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        // Render layout with content
        if (file_exists($layoutFile)) {
            require $layoutFile;
        } else {
            echo $content;
        }
    }

    /**
     * Return JSON response (for AJAX)
     */
    protected function json(array $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    /**
     * Validate required fields
     */
    protected function validate(array $data, array $rules): array
    {
        $errors = [];
        foreach ($rules as $field => $rule) {
            $value = $data[$field] ?? '';
            $ruleParts = explode('|', $rule);

            foreach ($ruleParts as $part) {
                if ($part === 'required' && empty($value)) {
                    $errors[$field] = ucfirst($field) . ' is required.';
                    break;
                }
                if (strpos($part, 'min:') === 0 && strlen($value) < (int) substr($part, 4)) {
                    $errors[$field] = ucfirst($field) . ' must be at least ' . substr($part, 4) . ' characters.';
                    break;
                }
                if (strpos($part, 'max:') === 0 && strlen($value) > (int) substr($part, 4)) {
                    $errors[$field] = ucfirst($field) . ' must be at most ' . substr($part, 4) . ' characters.';
                    break;
                }
                if ($part === 'email' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $errors[$field] = 'Please enter a valid email address.';
                    break;
                }
                if ($part === 'numeric' && !is_numeric($value)) {
                    $errors[$field] = ucfirst($field) . ' must be a number.';
                    break;
                }
            }
        }
        return $errors;
    }
}

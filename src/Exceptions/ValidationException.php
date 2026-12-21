<?php

declare(strict_types=1);

namespace Laravel\Forge\Exceptions;

use Exception;

class ValidationException extends Exception
{
    /**
     * The array of errors.
     */
    public array $errors;

    /**
     * Create a new exception instance.
     */
    public function __construct(array $errors)
    {
        parent::__construct(static::summarize($errors));

        $this->errors = $errors;
    }

    /**
     * The array of errors.
     */
    public function errors(): array
    {
        return $this->errors;
    }

    /**
     * Create a human-readable summary of the validation errors.
     */
    protected static function summarize(array $errors): string
    {
        $fieldErrors = isset($errors['errors']) && is_array($errors['errors'])
            ? $errors['errors']
            : $errors;

        $messages = [];

        array_walk_recursive($fieldErrors, function ($message) use (&$messages) {
            if (is_string($message) && $message !== '') {
                $messages[] = $message;
            }
        });

        if (count($messages) === 0) {
            return 'The given data failed to pass validation.';
        }

        $summary = $messages[0];

        if (($additional = count($messages) - 1) > 0) {
            $summary .= sprintf(' (and %d more %s)', $additional, $additional === 1 ? 'error' : 'errors');
        }

        return 'The given data failed to pass validation. '.$summary;
    }
}

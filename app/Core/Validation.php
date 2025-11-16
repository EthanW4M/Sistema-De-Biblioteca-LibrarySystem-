<?php

namespace App\Core;

/**
 * Clase de Validación (nuestro "Bouncer").
 * Se encarga de validar datos de formularios (ej. $_POST)
 * basándose en un conjunto de reglas.
 */
class Validation
{
    /**
     * @var array $errors Almacena los mensajes de error.
     */
    private $errors = [];

    /**
     * Valida los datos contra un conjunto de reglas.
     *
     * @param array $data Los datos a validar (ej. $_POST).
     * @param array $ruleset El set de reglas (ej. ['email' => 'required|email']).
     * @return bool Devuelve 'true' si pasa la validación, 'false' si hay errores.
     */
    public function validate($data, $ruleset)
    {
        // Limpiamos errores antiguos
        $this->errors = [];

        foreach ($ruleset as $field => $rules) {
            // $field sería 'email', $rules sería 'required|email'
            $rules = explode('|', $rules); // ['required', 'email']
            $value = $data[$field] ?? null; // Valor del formulario

            foreach ($rules as $rule) {
                // $rule sería 'required', luego 'email'
                
                // Para reglas con parámetros (ej. min:8)
                $params = [];
                if (strpos($rule, ':')) {
                    [$rule, $param] = explode(':', $rule, 2);
                    $params[] = $param;
                }

                // Construimos el nombre del método a llamar
                // ej. 'required' -> 'validateRequired'
                $methodName = 'validate' . ucfirst($rule);

                if (method_exists($this, $methodName)) {
                    // Llama al método (ej. $this->validateRequired($field, $value))
                    $this->{$methodName}($field, $value, $params);
                }
            }
        }

        // Si el array de errores está vacío, la validación pasó
        return empty($this->errors);
    }

    /**
     * Devuelve todos los errores encontrados.
     * @return array
     */
    public function getErrors()
    {
        return $this->errors;
    }

    /**
     * Regla 'required': El campo no puede estar vacío.
     */
    private function validateRequired($field, $value, $params)
    {
        if (empty($value)) {
            $this->errors[$field][] = "El campo {$field} es obligatorio.";
        }
    }

    /**
     * Regla 'email': El campo debe ser un email válido.
     */
    private function validateEmail($field, $value, $params)
    {
        if (!empty($value) && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field][] = "El campo {$field} no es un correo válido.";
        }
    }

    /**
     * Regla 'minLength': El campo debe tener un mínimo de caracteres.
     */
    private function validateMinLength($field, $value, $params)
    {
        $min = $params[0] ?? 1;
        if (!empty($value) && strlen($value) < $min) {
            $this->errors[$field][] = "El campo {$field} debe tener al menos {$min} caracteres.";
        }
    }

    /**
     * Regla 'maxLength': El campo debe tener un máximo de caracteres.
     */
    private function validateMaxLength($field, $value, $params)
    {
        $max = $params[0]; // Ej. '13'
        if (!empty($value) && strlen($value) > $max) {
            $this->errors[$field][] = "El campo {$field} no debe tener más de {$max} caracteres.";
        }
    }

    /**
     * Regla 'numeric': El campo debe ser un número.
     */
    private function validateNumeric($field, $value, $params)
    {
        if (!empty($value) && !is_numeric($value)) {
            $this->errors[$field][] = "El campo {$field} debe ser un valor numérico.";
        }
    }

    /**
     * Regla 'digits': El campo debe ser solo dígitos (números enteros no negativos).
     */
    private function validateDigits($field, $value, $params)
    {
        if (!empty($value) && !ctype_digit((string) $value)) {
            $this->errors[$field][] = "El campo {$field} solo debe contener números (0-9).";
        }
    }

    /**
     * Regla 'max': El valor numérico no debe exceder un máximo.
     */
    private function validateMax($field, $value, $params)
    {
        $max = $params[0]; // Ej. '10000'
        if (!empty($value) && is_numeric($value) && $value > $max) {
            $this->errors[$field][] = "El campo {$field} no debe ser mayor que {$max}.";
        }
    }
}
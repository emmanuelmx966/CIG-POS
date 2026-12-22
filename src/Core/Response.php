<?php
declare(strict_types=1);
/**
 * CIG-POS - Objeto Response
 *
 * @category  Core
 * @package   CIG\Core
 * @author    Emmanuel Caballero De La Rosa
 * @copyright Copyright (c) 2026 Emmanuel Caballero De La Rosa
 * @license   LICENSE (Propietaria)
 * @version   0.1.0-dev.1
 * @since     0.1.0-dev.1
 */

namespace CIG\Core;

/**
 * Representa una respuesta HTTP.
 */
class Response
{
    /** @var string */
    private string $content;

    /** @var int */
    private int $statusCode;

    /** @var array<string, string> */
    private array $headers;

    /**
     * Constructor.
     *
     * @param string $content    Contenido.
     * @param int    $statusCode Código HTTP.
     * @param array  $headers    Cabeceras.
     */
    public function __construct(string $content = '', int $statusCode = 200, array $headers = [])
    {
        $this->content = $content;
        $this->statusCode = $statusCode;
        $this->headers = $headers;
    }

    /**
     * Crea una respuesta JSON.
     *
     * @param mixed $data       Datos.
     * @param int   $statusCode Código HTTP.
     *
     * @return self
     */
    public static function json(mixed $data, int $statusCode = 200): self
    {
        return new self(
            json_encode($data, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
            $statusCode,
            ['Content-Type' => 'application/json; charset=utf-8']
        );
    }

    /**
     * Crea una respuesta HTML.
     *
     * @param string $html       HTML.
     * @param int    $statusCode Código HTTP.
     *
     * @return self
     */
    public static function html(string $html, int $statusCode = 200): self
    {
        return new self($html, $statusCode, ['Content-Type' => 'text/html; charset=utf-8']);
    }

    /**
     * Envía la respuesta al cliente.
     *
     * @return void
     */
    public function send(): void
    {
        http_response_code($this->statusCode);
        foreach ($this->headers as $name => $value) {
            header("$name: $value");
        }
        echo $this->content;
    }

    /** @return string */
    public function getContent(): string { return $this->content; }

    /** @return int */
    public function getStatusCode(): int { return $this->statusCode; }
}

<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * The whole demo. Two routes: a page you can look at, and a JSON endpoint you
 * can curl — enough to prove routing, the container, and request/response
 * handling all survive the trip through dply's OpenWhisk adapter.
 */
class DemoController extends AbstractController
{
    #[Route('/', name: 'home', methods: ['GET'])]
    public function home(): Response
    {
        $php = PHP_VERSION;
        $symfony = \Symfony\Component\HttpKernel\Kernel::VERSION;

        $html = <<<HTML
            <!doctype html>
            <html lang="en">
            <head>
                <meta charset="utf-8">
                <meta name="viewport" content="width=device-width, initial-scale=1">
                <title>Symfony on dply</title>
                <style>
                    :root { color-scheme: light; }
                    * { box-sizing: border-box; }
                    body {
                        margin: 0; min-height: 100vh; display: grid; place-items: center;
                        background: #faf7f3; color: #2a2724;
                        font: 16px/1.6 ui-sans-serif, system-ui, -apple-system, sans-serif;
                        padding: 24px;
                    }
                    .card {
                        background: #fff; border-radius: 22px; padding: 40px;
                        box-shadow: 0 1px 3px rgba(42,39,36,.05); max-width: 520px; width: 100%;
                    }
                    h1 { margin: 0 0 8px; font-size: 30px; letter-spacing: -.02em; }
                    p { margin: 0 0 24px; color: #7d766e; }
                    dl { display: grid; grid-template-columns: auto 1fr; gap: 8px 16px; margin: 0 0 24px; }
                    dt { color: #7d766e; font-size: 14px; }
                    dd { margin: 0; font-size: 14px; font-weight: 600; }
                    a { display: inline-block; background: #4f7a5e; color: #fff; text-decoration: none;
                        padding: 12px 22px; border-radius: 999px; font-weight: 600; font-size: 14px; }
                </style>
            </head>
            <body>
                <div class="card">
                    <h1>It runs.</h1>
                    <p>A real Symfony app on DigitalOcean Functions — no server to manage.</p>
                    <dl>
                        <dt>Symfony</dt><dd>{$symfony}</dd>
                        <dt>PHP</dt><dd>{$php}</dd>
                        <dt>Deployed by</dt><dd>dply serverless</dd>
                    </dl>
                    <a href="/api/hello?name=world">Try the JSON endpoint &rarr;</a>
                </div>
            </body>
            </html>
            HTML;

        return new Response($html);
    }

    #[Route('/api/hello', name: 'hello', methods: ['GET'])]
    public function hello(Request $request): JsonResponse
    {
        return $this->json([
            'message' => sprintf('Hello, %s!', $request->query->get('name', 'there')),
            'framework' => 'symfony',
            'symfony_version' => \Symfony\Component\HttpKernel\Kernel::VERSION,
            'php_version' => PHP_VERSION,
            'powered_by' => 'dply serverless',
            'time' => date('c'),
        ]);
    }
}

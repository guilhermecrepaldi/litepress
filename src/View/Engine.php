<?php

namespace LitePress\View;

class Engine
{
    private string $viewPath;
    private string $cachePath;
    private array $shared = [];

    public function __construct(string $viewPath = null, string $cachePath = null)
    {
        $this->viewPath = $viewPath ?? dirname(__DIR__, 2) . '/resources/views';
        $this->cachePath = $cachePath ?? dirname(__DIR__, 2) . '/storage/cache/views';
    }

    public function share(string $key, mixed $value): void
    {
        $this->shared[$key] = $value;
    }

    public function render(string $view, array $data = []): string
    {
        $viewPath = $this->viewPath . '/' . str_replace('.', '/', $view) . '.lp.php';

        if (!file_exists($viewPath)) {
            throw new \RuntimeException("View not found: {$view}");
        }

        $cacheFile = $this->cachePath . '/' . md5($viewPath) . '.php';

        if ($this->needsRecompile($viewPath, $cacheFile)) {
            $compiled = $this->compile(file_get_contents($viewPath));
            file_put_contents($cacheFile, $compiled);
        }

        $data = array_merge($this->shared, $data);
        extract($data);

        ob_start();
        require $cacheFile;
        return ob_get_clean();
    }

    private function compile(string $content): string
    {
        // variaveis: {{ $var }} -> <?= htmlspecialchars($var) ?>
        $content = preg_replace('/\{\{(.+?)\}\}/', '<?= htmlspecialchars($1) ?>', $content);

        // sem escape: {!! $var !!} -> <?= $var ?>
        $content = preg_replace('/\{!!(.+?)!!\}/', '<?= $1 ?>', $content);

        // @if -> <?php if(...): ?>
        $content = preg_replace('/@if\((.+?)\)/', '<?php if($1): ?>', $content);

        // @elseif -> <?php elseif(...): ?>
        $content = preg_replace('/@elseif\((.+?)\)/', '<?php elseif($1): ?>', $content);

        // @else -> <?php else: ?>
        $content = preg_replace('/@else/', '<?php else: ?>', $content);

        // @endif -> <?php endif; ?>
        $content = preg_replace('/@endif/', '<?php endif; ?>', $content);

        // @foreach -> <?php foreach(...): ?>
        $content = preg_replace('/@foreach\((.+?)\)/', '<?php foreach($1): ?>', $content);

        // @endforeach -> <?php endforeach; ?>
        $content = preg_replace('/@endforeach/', '<?php endforeach; ?>', $content);

        // @for -> <?php for(...): ?>
        $content = preg_replace('/@for\((.+?)\)/', '<?php for($1): ?>', $content);

        // @endfor -> <?php endfor; ?>
        $content = preg_replace('/@endfor/', '<?php endfor; ?>', $content);

        // @while -> <?php while(...): ?>
        $content = preg_replace('/@while\((.+?)\)/', '<?php while($1): ?>', $content);

        // @endwhile -> <?php endwhile; ?>
        $content = preg_replace('/@endwhile/', '<?php endwhile; ?>', $content);

        // @php -> <?php 
        $content = preg_replace('/@php/', '<?php ', $content);

        // @endphp -> ?>
        $content = preg_replace('/@endphp/', ' ?>', $content);

        // @include('view') -> <?php require ...
        $content = preg_replace_callback('/@include\([\'"](.+?)[\'"]\)/', function ($m) {
            $path = $this->viewPath . '/' . str_replace('.', '/', $m[1]) . '.lp.php';
            return "<?php require '{$path}'; ?>";
        }, $content);

        return $content;
    }

    private function needsRecompile(string $viewPath, string $cacheFile): bool
    {
        if (!file_exists($cacheFile)) return true;
        return filemtime($viewPath) > filemtime($cacheFile);
    }
}

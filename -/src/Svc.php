<?php namespace std\cache;

class Svc
{
    public static $instance;

    /**
     * @return \std\cache\Svc
     */
    public static function getInstance()
    {
        if (!isset(static::$instance)) {
            static::$instance = new self();
        }

        return static::$instance;
    }

    //
    // runtime
    //

    private $byPath = [];

    public function runtime($path, $keyArgs, \Closure $renderCallback, $enabled = true)
    {
        if ($enabled) {
            $fullPath = path($path, jmd5($keyArgs));

            if (!isset($this->byPath[$fullPath])) {
                $this->byPath[$fullPath] = call_user_func($renderCallback);
            }

            return $this->byPath[$fullPath];
        } else {
            return call_user_func($renderCallback);
        }
    }

    public function runtimeGet($path, $keyArgs = [])
    {
        $fullPath = path($path, jmd5($keyArgs));

        return $this->byPath[$fullPath] ?? null;
    }

    public function runtimeDrop($path, $keyArgs = [])
    {
        $fullPath = path($path, jmd5($keyArgs));

        if (isset($this->byPath[$fullPath])) {
            unset($this->byPath[$fullPath]);
        }
    }

    public function runtimeFlush()
    {
        $this->byPath = [];
    }

    public function drop($path, $keyArgs = [])
    {
        $filePath = abs_path('cache', $path, jmd5($keyArgs));

        if (file_exists($filePath)) {
            unlink($filePath);
        }
    }

    public function dropPath($path)
    {
        $filePath = abs_path('cache', $path);

        if (file_exists($filePath)) {
            delete_dir($filePath);
        }
    }

    //
    // file
    //

    public function afile($path, $keyArgs, \Closure $renderCallback, $enabled = true, $runtimeEnabled = true)
    {
        return $this->file($path, $keyArgs, $renderCallback, $enabled, $runtimeEnabled, 'array');
    }

    public function jfile($path, $keyArgs, \Closure $renderCallback, $enabled = true, $runtimeEnabled = true)
    {
        return $this->file($path, $keyArgs, $renderCallback, $enabled, $runtimeEnabled, 'json');
    }

    public function file($path, $keyArgs, \Closure $renderCallback, $enabled = true, $runtimeEnabled = true, $mode = false)
    {
        if ($enabled) {
            return $this->runtime($path, $keyArgs, function () use ($path, $keyArgs, $renderCallback, $mode) {
                $filePath = abs_path('cache', $path, jmd5($keyArgs));

                [$readMethod, $writeMethod] = $this->getRWMethods($mode);

                $data = $readMethod($filePath);

                if (null === $data) {
                    $data = call_user_func($renderCallback);

                    $writeMethod($filePath, $data);
                }

                return $data;
            },                    $runtimeEnabled);
        } else {
            return call_user_func($renderCallback);
        }
    }

    private function getRWMethods($mode)
    {
        $readMethod = 'read';
        $writeMethod = 'write';

        if ($mode == 'array') {
            $readMethod = 'aread';
            $writeMethod = 'awrite';
        }

        if ($mode == 'json') {
            $readMethod = 'jread';
            $writeMethod = 'jwrite';
        }

        return [$readMethod, $writeMethod];
    }
}

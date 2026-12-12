# std-cache — кеш по ключу

- **Namespace:** `std\cache`
- **Путь:** `modules/std-cache`
- **Тип:** master
- **Хелпер:** `cache()` → `\std\cache\Svc::getInstance()` (обычный синглтон, **не** `Service`).

## Назначение

Удобный «мемоизирующий» кеш: обернуть дорогое вычисление и переиспользовать результат — в памяти (runtime) и/или в файле (`cache/...`).

## API (`std\cache\Svc`)

Ключ строится как `path + jmd5($keyArgs)`.

- **Runtime:** `runtime($path, $keyArgs, Closure $render, $enabled=true)` — вычислить/взять из памяти; `runtimeGet`, `runtimeDrop`.
- **Файл:** `file($path, $keyArgs, Closure, $enabled, $runtimeEnabled, $mode)`, а также `afile(...)` (PHP-массив через `aread/awrite`) и `jfile(...)` (JSON через `jread/write`). При отсутствии/`null` файла значение вычисляется и записывается.
- **Удаление:** `drop($path, $keyArgs)`, `dropPath($path)` (рекурсивно).

Файлы складываются в `cache/<path>/<md5>`.

## Пример

```php
$data = cache()->jfile('my/data', ['id' => $id], function () use ($id) {
    return expensive_computation($id);
});
```

## Замечания

- Не путать с ядровым `ewma\Cache\Cache` (`$app->cache`), который читает/пишет кеши ядра (`cache/autoload.php` и др.). `std-cache` — прикладной кеш по ключу.
- `mode` по умолчанию — `read/write` (строки); `array` → `aread/awrite`; `json` → `jread/write`.

## 0.1.1

- `runtimeFlush()` — сбросить рантайм-кеш по путям.
- JSON-файлы пишутся через `jwrite()`.

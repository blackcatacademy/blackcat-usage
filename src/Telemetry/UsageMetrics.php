<?php

declare(strict_types=1);

namespace BlackCat\Usage\Telemetry;

final class UsageMetrics
{
    /** @var array<string,int> */
    private array $counters = [];

    public function __construct(private readonly ?string $prometheusFile)
    {
    }

    public function increment(string $metric, int $value = 1): void
    {
        $this->counters[$metric] = ($this->counters[$metric] ?? 0) + $value;
        $this->flush();
    }

    private function flush(): void
    {
        if ($this->prometheusFile === null) {
            return;
        }

        if (!is_dir(dirname($this->prometheusFile))) {
            mkdir(dirname($this->prometheusFile), 0777, true);
        }

        $lines = [];
        foreach ($this->counters as $name => $value) {
            $lines[] = sprintf('%s %d', $name, $value);
        }

        file_put_contents($this->prometheusFile, implode("\n", $lines));
    }
}

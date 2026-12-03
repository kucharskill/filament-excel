<?php

namespace pxlrbt\FilamentExcel\Exports\Concerns;

use Closure;
use Maatwebsite\Excel\Excel;

trait WithWriterType
{
    protected ?string $writerType = null;

    protected ?Closure $writerTypeCallback = null;

    public function withWriterType(Closure|string|null $writerType = null): static
    {
        $this->writerType = is_string($writerType) ? $writerType : null;
        $this->writerTypeCallback = $writerType instanceof Closure ? $writerType : null;

        return $this;
    }

    protected function getWriterType(): ?string
    {
        return $this->evaluate($this->writerTypeCallback) ?? $this->writerType ?? Excel::XLSX;
    }

    protected function resolveWriterType(): void
    {
        if ($writerType = data_get($this->formData, 'writer_type')) {
            if ($this->writerTypeCallback !== null) {
                $writerType = $this->evaluate($this->writerTypeCallback, ['writerType' => $writerType]);
            }

            $this->withWriterType($writerType);
        }
    }

    protected function getDefaultExtension(): string
    {
        return $this->getWriterType() ? strtolower($this->getWriterType()) : 'xlsx';
    }
}

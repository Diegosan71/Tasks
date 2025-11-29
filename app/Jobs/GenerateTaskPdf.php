<?php

namespace App\Jobs;

use App\Models\Task;
use Barryvdh\DomPDF\PDF;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class GenerateTaskPdf implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $task;

    public function __construct(Task $task)
    {
        // El job recibe la tarea
        $this->task = $task;
    }

    public function handle(): void
    {
        // Render de vista Blade a PDF
        $pdf = PDF::loadView('pdf.task', [
            'task' => $this->task
        ]);

        // Guardar PDF en storage/app/tasks/
        Storage::put("tasks/{$this->task->id}.pdf", $pdf->output());
    }
}

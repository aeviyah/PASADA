<x-filament-panels::page>
  <form class="glass" wire:submit.prevent="draft">{{ $this->form }}
    <div style="display:flex;gap:.5rem;margin-top:1rem;flex-wrap:wrap">
      <button class="btn primary" type="submit">Draft</button><button class="btn" type="button" wire:click="publish">Publish to Announcements</button>
      <button class="btn" type="button" wire:click="export('pdf')">PDF</button><button class="btn" type="button" wire:click="export('docx')">Word</button>
    </div><small>Drafts are templates filled with your topic and notes. Always review before publishing.</small>
  </form>
</x-filament-panels::page>

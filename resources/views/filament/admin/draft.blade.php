<x-filament-panels::page>
  <form class="glass draft-editor-workspace" wire:submit.prevent="draft">{{ $this->form }}
    <div class="draft-action-group">
      <button class="btn primary" type="submit">Draft</button><button class="btn" type="button" wire:click="publish">Publish to Announcements</button>
      <button class="btn" type="button" wire:click="export('pdf')">PDF</button><button class="btn" type="button" wire:click="export('docx')">Word</button>
    </div><small class="draft-editor-note">Drafts are templates filled with your topic and notes. Always review before publishing.</small>
  </form>
</x-filament-panels::page>

<x-filament-panels::page>
  <div class="chatbot-analytics-grid">
    <section class="chatbot-analytics-panel">
      <header><span class="analytics-overline">Conversation trends</span><h2>Top questions</h2></header>
      <div class="analytics-question-list">
        @forelse($this->top() as $r)
          <article><span class="analytics-count">{{ $r->c }}×</span><p>{{ $r->prompt }}</p></article>
        @empty
          <p class="analytics-empty">No questions have been recorded yet.</p>
        @endforelse
      </div>
    </section>
    <section class="chatbot-analytics-panel">
      <header><span class="analytics-overline">Needs review</span><h2>Unanswered questions</h2><p>Add useful responses to Chatbot FAQ.</p></header>
      <div class="analytics-question-list">
        @forelse($this->unanswered() as $r)
          <article><span class="analytics-count">{{ $r->c }}×</span><p>{{ $r->prompt }}</p></article>
        @empty
          <p class="analytics-empty">No unanswered questions need review.</p>
        @endforelse
      </div>
    </section>
  </div>
</x-filament-panels::page>

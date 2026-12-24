<span class="badge {{ ['new' => 'badge-green', 'contacted' => 'badge-blue', 'won' => 'badge-orange'][$status] ?? 'badge-gray' }}">{{ \App\Models\ContactRequest::STATUSES[$status] ?? $status }}</span>

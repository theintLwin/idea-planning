@props(['status', 'statusCount'])

<a href="/ideas?status={{ $status->value }}" class="btn btn-outline-primary rounded-4 me-3 {{ request('status')==$status->value?'btn-primary text-white' : '' }}">
                    {{ $status->label() }} <span class="badge text-bg-secondary">{{ $statusCount->get($status->value) }}</span>
</a>
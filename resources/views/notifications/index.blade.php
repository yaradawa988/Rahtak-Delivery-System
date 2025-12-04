@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4 text-center">جميع الإشعارات</h2>
    <div class="d-flex justify-content-between align-items-center mb-3">
    <button id="clear-notifications" class="btn btn-danger btn-sm">
        <i class="bi bi-trash"></i> حذف جميع الإشعارات
    </button>
</div>

    @php
        $notifications = auth()->user()->notifications()->latest()->get();


        $statusColors = [
            'pending'     => ['bg' => 'bg-orange-pastel', 'text' => 'text-orange-dark', 'icon' => 'bi-bell-fill', 'iconColor' => '#FF8C42'],
            'in_progress' => ['bg' => 'bg-orange-pastel', 'text' => 'text-orange-dark', 'icon' => 'bi-bell-fill', 'iconColor' => '#FF8C42'],
            'on_the_way'  => ['bg' => 'bg-orange-pastel', 'text' => 'text-orange-dark', 'icon' => 'bi-bell-fill', 'iconColor' => '#FF8C42'],
            'delivered'   => ['bg' => 'bg-success-light', 'text' => 'text-success-dark', 'icon' => 'bi-check-circle-fill', 'iconColor' => '#155724'],
            'cancelled'   => ['bg' => 'bg-danger-light', 'text' => 'text-danger-dark', 'icon' => 'bi-x-circle-fill', 'iconColor' => '#721C24'],
        ];

        $statusArabic = [
            'pending'     => 'قيد الانتظار',
            'in_progress' => 'قيد التنفيذ',
            'on_the_way'  => 'في الطريق',
            'delivered'   => 'تم التسليم',
            'cancelled'   => 'ملغى',
        ];
    @endphp

    @if($notifications->isEmpty())
        <p class="text-center text-muted">لا توجد إشعارات.</p>
    @else
        <div class="row g-3">
            @foreach($notifications as $notification)
                @php
                    $message = $notification->data['message'] ?? 'لديك إشعار جديد';
                    $orderId = $notification->data['order_id'] ?? null;
                    $status  = $notification->data['status'] ?? null;
                    $readClass = $notification->read_at ? '' : 'border-start border-4 border-orange-dark';
                    $colorClass = $statusColors[$status]['bg'] ?? 'bg-secondary-light';
                    $textClass = $statusColors[$status]['text'] ?? 'text-dark';
                    $iconClass = $statusColors[$status]['icon'] ?? 'bi-bell-fill';
                    $iconColor = $statusColors[$status]['iconColor'] ?? '#000';
                    $statusText = $statusArabic[$status] ?? $status;
                @endphp

                <div class="col-12">
                    <div class="card shadow-sm {{ $readClass }} notification-card {{ $colorClass }}">
                        <div class="card-body d-flex justify-content-between align-items-start gap-3">
                            <div class="d-flex align-items-center gap-3 flex-grow-1">
                                <i class="bi {{ $iconClass }} fs-3" style="color: {{ $iconColor }};"></i>
                                <div>
                                    @if($orderId)
                                        <p class="mb-1 fw-bold">
                                            طلب رقم #{{ $orderId }} 
                                            <span class="badge {{ $colorClass }} {{ $textClass }}">
                                                {{ $statusText }}
                                            </span>
                                        </p>
                                    @endif
                                    <p class="mb-1">{{ $message }}</p>
                                    <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                                </div>
                            </div>

                            @if(!$notification->read_at)
                                <button class="btn btn-sm btn-outline-success mark-read-btn" data-id="{{ $notification->id }}">
                                    <i class="bi bi-check2-circle"></i> تعليم كمقروء
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection

@section('styles')
<style>

.bg-orange-pastel { background-color: #FFE5B4 !important; }
.text-orange-dark { color: #FF8C42 !important; }

.bg-success-light { background-color: #D4EDDA !important; }
.text-success-dark { color: #155724 !important; }

.bg-danger-light { background-color: #F8D7DA !important; }
.text-danger-dark { color: #721C24 !important; }

.bg-secondary-light { background-color: #E2E3E5 !important; }

.notification-card {
    transition: transform 0.2s, box-shadow 0.2s;
    border-radius: 0.5rem;
}
.notification-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}
</style>


@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const buttons = document.querySelectorAll('.mark-read-btn');

    buttons.forEach(button => {
        button.addEventListener('click', function () {
            const notificationId = this.dataset.id;
            const token = '{{ csrf_token() }}';
            const card = this.closest('.card');

            fetch(`/notifications/${notificationId}/mark-read`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token
                }
            })
            .then(res => res.json())
            .then(data => {
                if(data.success){
                    card.classList.remove('border-start', 'border-4', 'border-orange-dark');
                    this.remove();
                }
            })
            .catch(err => console.error(err));
        });
    });
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const buttons = document.querySelectorAll('.mark-read-btn');
    buttons.forEach(button => {
        button.addEventListener('click', function () {
            const notificationId = this.dataset.id;
            const token = '{{ csrf_token() }}';
            const card = this.closest('.card');

            fetch(`/notifications/${notificationId}/mark-read`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token
                }
            })
            .then(res => res.json())
            .then(data => {
                if(data.success){
                    card.classList.remove('border-start', 'border-4', 'border-orange-dark');
                    this.remove();
                }
            })
            .catch(err => console.error(err));
        });
    });

    const clearBtn = document.getElementById('clear-notifications');
    clearBtn.addEventListener('click', function() {
        if(!confirm('هل أنت متأكد أنك تريد حذف جميع الإشعارات؟')) return;

        fetch('{{ route('notifications.clear') }}', {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            if(data.success){
                
                document.querySelectorAll('.notification-card').forEach(card => card.remove());
                alert(data.message);
            }
        })
        .catch(err => console.error(err));
    });

});
</script>
@section('scripts')
@endsection


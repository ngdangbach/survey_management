@php
    $steps = [
        ['icon' => 'fa-pen', 'label' => '案件名'],
        ['icon' => 'fa-envelope', 'label' => 'お問い合わせ内容'],
        ['icon' => 'fa-list', 'label' => 'リスト作成'],
        ['icon' => 'fa-file', 'label' => 'LP設定'],
        ['icon' => 'fa-check', 'label' => '確認'],
    ];
@endphp

<div class="d-flex align-items-center justify-content-center mt-3 mx-auto" style="max-width: 800px">
    @foreach ($steps as $index => $step)
        @php $stepNumber = $index + 1; @endphp
        <div class="d-flex flex-column align-items-center stepper-item" data-step="{{ $stepNumber }}">
            <div class="rounded-circle d-flex align-items-center justify-content-center
                        {{ $stepNumber ? 'bg-active text-white' : 'bg-inactive text-inactive' }}"
                style="width: 48px; height: 48px;">
                <i class="fas {{ $step['icon'] }}"></i>
            </div>
            <span class="mt-2">{{ $step['label'] }}</span>
        </div>
        @if ($stepNumber < count($steps))
            <div class="flex-grow-1 mx-4"
                style="height:1px; background-color: black;"></div>
        @endif
    @endforeach
</div>
<script>
    const updateStepper = (step) => {
        document.querySelectorAll('.stepper-item').forEach(el => {
            const stepNum = parseInt(el.dataset.step);
            const circle = el.querySelector('.rounded-circle');

            if (stepNum < step) {
                circle.classList.add('bg-active', 'text-white');
                circle.classList.remove('bg-inactive', 'text-inactive');
            } else if (stepNum === step) {
                circle.classList.add('bg-active', 'text-white');
                circle.classList.remove('bg-inactive', 'text-inactive');
            } else {
                circle.classList.add('bg-inactive', 'text-inactive');
                circle.classList.remove('bg-active', 'text-white');
            }
        });
    };
</script>
<style>
        .bg-inactive {
        background-color: #C0C0C0;
    }
    .bg-active {
        background-color: #2993D0;
    }
    .text-inactive {
        color: #939393;
    }
    .rounded-circle {
        font-size: 20px;
    }
</style>
@extends('layouts.app')

@section('title', 'Create survey')

@section('content')
    <!-- Stepper -->  
    @include ('surveys.components.stepper')   

    {{-- Form --}}  
    <!-- <form id="multiStepForm" method="POST" action="{{ route('surveys.store') }}" class="d-flex align-items-center flex-column"> -->
    <form id="multiStepForm" method="GET" action="{{ route('surveys.index') }}" class="d-flex align-items-center flex-column">

        @csrf
        <div>
            <h3 id="formTitle" class="mt-5 mb-3"></h3>

            @include('surveys.steps.step1')

            @include('surveys.steps.step2')

            @include('surveys.steps.step3')

            @include('surveys.steps.step4')

            @include('surveys.steps.step5')

            {{-- Navigation Buttons --}}
            <div class="d-flex justify-content-center mt-4">
                <button type="button" class="btn btn-outline-primary me-3" id="prevBtn">前に戻る</button>
                <button type="button" class="btn btn-primary" id="nextBtn">次へ</button>
                <button type="submit" class="btn btn-primary" id="submitBtn">送信する</button>
            </div>
        </div>
    </form>
    
    <script>
        let currentStep = {{ $currentStep ?? 1 }};        
        const totalSteps = 5;
        const steps = document.querySelectorAll(".step");

        const showStep = (step) => {
            steps.forEach((el, i) => {
                el.classList.add('d-none');
                if (i + 1 === step) el.classList.remove('d-none');
            });

            const titles = {
                1: 'まずは案件名を入力してください。',
                2: 'お問い合わせ内容を入力してください。',
                3: 'リストを作成してください',
                4: 'LPの内容を設定してください',
                5: '送信内容を確認してください'
            };

            //Title
            document.getElementById('formTitle').innerText = titles[step] ?? '';

            // Nút next
            document.getElementById('nextBtn').style.display = step === totalSteps ? 'none' : 'inline-block';

            // Nút submit
            document.getElementById('submitBtn').classList.toggle('d-none', step !== totalSteps);

            updateStepper(step);

            if (step === 5) {
                const lastName = document.querySelector('[name="manager_last_name"]').value;
                const firstName = document.querySelector('[name="manager_first_name"]').value;
                const lastNameF = document.querySelector('[name="manager_last_name_furigana"]').value;
                const firstNameF = document.querySelector('[name="manager_first_name_furigana"]').value;
                const prefectures = Array.from(document.querySelectorAll('[name="prefectures[]"]:checked'))
                    .map(el => el.value) 
                    .join(', ');
                const selectedRadio = document.querySelector('input[name="send_method"]:checked');
                document.getElementById('review-title').innerText = document.querySelector('[name="title"]').value;

                document.getElementById('review-company-name').innerText = document.querySelector('[name="company_name"]').value;
                document.getElementById('review-person-in-charge').innerText =
                    `姓：${lastName} 名：${firstName} / せい：${lastNameF} めい：${firstNameF}`;
                document.getElementById('review-phone-number').innerText = document.querySelector('[name="phone_number"]').value;
                document.getElementById('review-email').innerText = document.querySelector('[name="email"]').value;
                document.getElementById('review-project-name').innerText = document.querySelector('[name="project_name"]').value;
                document.getElementById('review-inquiry-details').innerText = document.querySelector('[name="inquiry_details"]').value;

                document.getElementById('review-keyword').innerText = document.querySelector('[name="keyword"]').value;
                document.getElementById('review-prefecture').innerText = prefectures;
                document.getElementById('review-total-cases').innerText = document.querySelector('[name="total_cases"]').innerText;

                document.getElementById('review-scheduled-at').innerText = document.querySelector('[name="scheduled_at"]').value;
                if (selectedRadio) {
                    const label = selectedRadio.nextElementSibling;
                    document.getElementById('review-send-method').innerText = label.innerText;
                }

                document.getElementById('review-lp-title').innerText = document.querySelector('[name="lp_title"]').value;
                document.getElementById('review-description').innerText = document.querySelector('[name="description"]').value;

            }
        };

        document.getElementById('prevBtn').addEventListener('click', () => {
            if (currentStep > 1) {
                currentStep--;
                showStep(currentStep);
            }
        });

        document.getElementById('nextBtn').addEventListener('click', () => {
            if (validateStep(currentStep)) {
                currentStep++;
                showStep(currentStep);
            }
        });

        function validateStep(step) {
            const inputs = steps[step - 1].querySelectorAll("input, select, textarea");
            for (let input of inputs) {
                if (!input.checkValidity()) {
                    input.reportValidity(); 
                    return false;
                }
            }
            return true;
        }

        showStep(currentStep);
    </script>
@endsection
<style>
    .card {
        width: 50rem;
        margin-bottom: 20px;
    }
    span {
        font-size: 12px;
    }
    button.btn {
        width: 200px;
        border-radius: 20px;
        color: #2993D0;
    }
</style>
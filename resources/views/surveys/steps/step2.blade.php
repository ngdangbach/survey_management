<div class="card p-3 step {{ $currentStep === 2 ? '' : 'd-none' }}" id="step-2">
    <div class="mb-3">
        <label for="company_name" class="form-label">
            会社名
            <span class="text-danger">必須</span>
        </label>
        <input type="text" class="form-control" name="company_name" placeholder="会社名を入力" required>
    </div>
    <div>                       
        <label for="person_in_charge" class="form-label">担当者名</label>
        <div class="row">
            <div class="col-md-6">
                <input type="text" class="mb-3 form-control" name="manager_last_name" placeholder="性" required> <!-- Last name -->
                <input type="text" class="mb-3 form-control" name="manager_last_name_furigana" placeholder="せい" required> <!-- Last name (Furigana) -->
            </div>
            <div class="col-md-6">
                <input type="text" class="mb-3 form-control" name="manager_first_name" placeholder="名" required> <!-- First name --> 
                <input type="text" class="mb-3 form-control" name="manager_first_name_furigana" placeholder="めい" required> <!-- First name (Furigana) -->
            </div>
        </div>
    </div>
    <div class="mb-3">
        <label for="phone_number" class="form-label">電話番号</label>
        <input type="text" class="form-control" name="phone_number" placeholder="電話番号を入力" required>
    </div>
    <div class="mb-3">
        <label for="email" class="form-label">メールアドレス</label>
        <input type="email" class="form-control" name="email" placeholder="メールアドレスを入力" required>
    </div>
    <div class="mb-3">
        <label for="project_name" class="form-label">
            件名
            <span class="text-danger">必須</span>
        </label>
        <input type="text" class="form-control" name="project_name" placeholder="件名を入力" required>
    </div>
    <div class="mb-3">
        <label for="inquiry_details" class="form-label">
            お問い合わせ内容
            <span class="text-danger">必須</span>
        </label>
        <textarea type="text" class="form-control" name="inquiry_details" placeholder="お問い合わせを入力" style="height: 10vh" required></textarea>
    </div>
</div>
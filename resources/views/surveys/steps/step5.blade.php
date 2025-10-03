<div class="step {{ $currentStep === 5 ? '' : 'd-none' }}" id="step-5">
    
<div class="mt-2 mb-2">案件名</div>
    <div class="card review-card p-3">
        <span class="form-text" id="review-title"></span>
    </div>

    <div class="mt-2 mb-2">お問い合わせ内容</div>
    <div class="card review-card p-3">
        <div class="form-text">
            会社名 :
            <span id="review-company-name"></span>
        </div>
        <div class="form-text">
            担当者名 : 
            <span id="review-person-in-charge"></span>
        </div>
        <div class="form-text">
            電話番号 :
            <span id="review-phone-number"></span>
        </div>
        <div class="form-text">
            メールアドレス :
            <span id="review-email"></span>
        </div>
        <div class="form-text">
            件名 :
            <span id="review-project-name"></span>
        </div>
        <div class="form-text">
            お問い合わせ内容 :
            <span id="review-inquiry-details"></span>
        </div>
    </div>

    <div class="mt-2 mb-2">リスト作成</div>
    <div class="card review-card p-3">
        <div class="form-text">
            キーワード :
            <span id="review-keyword"></span>
        </div>
        <div class="form-text">
            都道府県 :
            <span id="review-prefecture"></span>
        </div>
        <div class="form-text">
            合計件数 :
            <span id="review-total-cases"></span>
        </div>
    </div>

    <div class="mt-2 mb-2">送信設定</div>
    <div class="card review-card p-3">
        <div class="form-text">
            送信日時 :
            <span id="review-scheduled-at"></span>
        </div>
        <div class="form-text">
            送信手段 :
            <span id="review-send-method"></span>
        </div>
    </div>
    <div class="mt-2 mb-2">LP内容</div>
    <div class="card review-card p-3">
        <div class="form-text">
            見出し :
            <span id="review-lp-title"></span>
        </div>
        <div class="form-text">
            説明文 :
            <span id="review-description"></span>
        </div>
    </div>
</div>
<style>
    .review-card {
        background-color: #f3f3f3;
    }
</style>


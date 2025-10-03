<div class="step {{ $currentStep === 3 ? '' : 'd-none' }}" id="step-3">
    <div class="card p-3">
        <div class="mb-3">
            <label for="keyword" class="form-label">キーワード</label>
            <input type="text" class="form-control" name="keyword" placeholder="キーワードを入力してください" required>
        </div>

        @php
            $prefectures = [
                '北海道', '青森県', '岩手県', '宮城県', '秋田県', '山形県',
                '福島県', '茨城県', '栃木県', '群馬県', '埼玉県', '千葉県',
                '東京都', '神奈川県', '新潟県', '富山県', '石川県', '福井県',
                '山梨県', '長野県', '岐阜県', '静岡県', '愛知県', '三重県',
                '滋賀県', '京都府', '大阪府', '兵庫県', '奈良県', '和歌山県',
                '鳥取県', '島根県', '岡山県', '広島県', '山口県',
                '徳島県', '香川県', '愛媛県', '高知県',
                '福岡県', '佐賀県', '長崎県', '熊本県', '大分県', '宮崎県', '鹿児島県', '沖縄県',
            ];

            $index = 0;

            // Chia mảng thành 6 cột 
            $chunks = array_chunk($prefectures, ceil(count($prefectures) / 6));

        @endphp

        <div class="mb-3">都道府県</div>
        <div class="container p-4" style="max-weight: 50px; background-color: #f3f3f3;">
            <div class="row">
                @foreach ($chunks as $chunk)
                    <div class="col-md-2">
                        @foreach ($chunk as $pref)
                            @php $index++; @endphp
                            <div class="form-check mb-3">
                                <input 
                                    type="checkbox" 
                                    class="form-check-input pref-count" 
                                    id="pref{{ $index }}" 
                                    name="prefectures[]" 
                                    value="{{ $pref }}"
                                >
                                <label class="form-check-label" for="pref{{ $index }}">
                                    {{ $pref }}
                                </label>
                            </div>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </div>     
    </div>


        <div class="card p-3" style="background-color: #f3f3f3;">
            <h4>合計件数: <a id="totalCases" name="total_cases">0</a></h4>
        </div>                           


    <h3 class="mb-3">送信する日時を設定してください</h3>

    <div class="card p-3">
        <div class="form-label">
            日時設定
            <span class="text-danger">必須</span>
        </div>
        <input
            type="datetime-local" 
            class="form-control mb-2" 
            name="scheduled_at" 
            min="{{ now()->format('Y-m-d\TH:i') }}" 
            style="width: 200px;" 
            required
        >
        <div class="form-text">※前の送信対応の全てが完了してから送信開始となるため、開始時間が遅れてしまう可能性がございます。</div>
    </div>

    <h3 class="mb-3">送信する手段を選択してください</h3>

    <div class="card p-3">
        <div class="mb-2">
            送信手段    
            <span class="text-danger">必須</span>
        </div>
        <div class="form-check">
            <input type="radio" class="form-check-input" id="send_method" name="send_method">
            <label class="form-check-label" for="send_method">メールで送信</label>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
            const checkboxes = document.querySelectorAll(".pref-count");
            const counter = document.getElementById("totalCases");

            function updateCount() {
                const checked = document.querySelectorAll(".pref-count:checked").length;
                if (checked === 0) {
                    counter.textContent = '0';
                } else {
                    counter.textContent = 6 * checked + ',000';
                }
            }

            checkboxes.forEach(cb => {
                cb.addEventListener("change", updateCount);
            });
        });
</script>
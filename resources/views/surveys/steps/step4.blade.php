<div class="step {{ $currentStep === 4 ? '' : 'd-none' }}" id="step-4">
    <div class="card p-3">
        <div class="mb-3">
            <div class="row">
                <div class="col-md-6 mb-3">            
                    <label for="hero_image" class="form-label">
                        ヒーロ画像
                        <span class="text-danger">必須</span>
                    </label>
                    <input type="file" class="form-control" name="hero_image" required>
                </div>            

                <div class="d-flex align-items-center col-md-6 form-text">
                    ※対応拡張子：.png, .jpg, .jpeg <br>
                    ※画像最適サイズ：1200×630
                </div>
            </div>        
        </div>
        <div class="mb-3">
            <div class="row">
                <div class="col-md-6 mb-3">            
                    <label for="favicon" class="form-label">
                        ファビコン
                        <span class="text-danger">必須</span>
                    </label>
                    <input type="file" class="form-control" name="favicon" required>
                </div>            

                <div class="d-flex align-items-center col-md-6 form-text">
                    ※対応拡張子：.ico、.png、.jpg、.jpeg <br>
                    ※画像最適サイズ：256×256
                </div>
            </div>        
        </div>       
        <div class="mb-3">
            <label for="lp-title" class="form-label">
                見出し
                <span class="text-danger">必須</span>
            </label>
            <input type="text" class="form-control" name="lp_title" placeholder="見出し文を入力" required>
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">
                説明文
                <span class="text-danger">必須</span>
            </label>
            <textarea type="text" class="form-control" style="height: 10vh;" name="description" placeholder="説明文を入力" required></textarea>
        </div>
    </div>
    <div class="d-flex justify-content-center">
        <button class="btn btn-outline-primary" style="border-radius: 8px; width:150px">プレビュー確認</button>
    </div>
</div>
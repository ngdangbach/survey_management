@extends('layouts.app')

@section('title', 'Companies')

@section('content')
    <form method="POST" action="{{ route('companies.store') }}" class="d-flex align-items-center flex-column" style="height: 100vh;">
        @csrf
        <div>
            <h4 class="mt-3 mb-3">会社情報作成</h4>
            <div class="card mx-auto p-3">
                <div class="mb-3">
                    <label for="company_name" class="form-label">
                        会社名
                        <span class="text-danger">必須</span>
                    </label>
                    <input type="text" class="form-control" name="company_name" placeholder="会社名を入力" required>
                </div>
                <div class="mb-3">
                    <label for="person_in_charge" class="form-label">
                        担当者名
                        <span class="text-danger">必須</span>
                    </label>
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
                    <label for="phone_number" class="form-label">
                        電話番号
                        <span class="text-danger">必須</span>
                    </label>
                    <input type="text" class="form-control" name="phone_number" placeholder="電話番号を入力" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">
                        メールアドレス
                        <span class="text-danger">必須</span>   
                    </label>
                    <input type="email" class="form-control" name="email" placeholder="メールアドレスを入力" required>
                </div>
            </div>
        </div>
        <div>
            <button type="button" class="btn btn-outline-primary me-3"
                onclick="window.location='{{ route('companies.index') }}'">一覧に戻る</button>
            <button type="submit" class="btn btn-primary">保存</button>
        </div>     
    </form>
@endsection
<style>
    .card {
        width: 45rem;
        height: 20rem;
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

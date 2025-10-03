@extends('layouts.app')

@section('title', 'Surveys')

@section('content')
    <h4>案件一覧</h4>
    <div class="d-flex">
        <x-search-bar name="search" action="{{ route('surveys.index') }}" placeholder="案件名・会社名" />
        <button 
            class="btn btn-primary ms-auto h-25" 
            onclick="window.location='{{ route('surveys.create') }}'"
        >
            + 追加
        </button>
    </div>
    <hr>
    <div style="color: #AFAFAF">1~10件目を表示 / 全50件</div>
    <table class="table table-hover mt-3">
        <colgroup>
            <col style="width: 30%;">
            <col style="width: 8%;">
            <col style="width: 25%;">
            <col style="width: 12%;">
            <col style="width: 15%;">
            <col style="width: 15%;">
        </colgroup>
        <thead>
            <tr>
                <th scope="col" class="ps-5">案件名</th> <!--Title-->
                <th scope="col">ステータス</th> <!--Status-->
                <th scope="col">会社名</th> <!--Company name-->
                <th scope="col">リスト件数</th> <!--Survey count-->
                <th scope="col">商談件数</th> <!--Negotiation count-->
                <th scope="col">送信開始日時</th> <!--Transmission start date and time-->
            </tr>
        </thead>
        <tbody>
            <!-- <tr>
                <td class="ps-5">営業リスト作成のお願い</td>
                <td>
                    <div id="waiting"> class="text-center m-2 p-2">Waiting</div>
                </td>
                <td>株式会社</td>
                <td>100件</td>
                <td>20件</td>
                <td>2024/09/01 10:00</td>
            </tr> -->
        </tbody>
    </table>
    <nav>
        <ul class="pagination">
            <li class="page-item disabled"><a class="page-link" href="#" ><</a></li>
            <li class="page-item active">
                <a class="page-link" href="#" aria-current="page">1</a>
            </li>
            <li class="page-item disabled"><a class="page-link" href="#">></a></li>
        </ul>
    </nav>
    </div>

@endsection

<style>
    #status {
        color: #C21010;
        background-color: #FFD9D9;
        border-radius: 20px;
    }
</style>
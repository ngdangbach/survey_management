@extends('layouts.app')

@section('title', 'Companies')

@section('content')
    <h4>会社一覧</h4>
    <pre id="userInfo"></pre>
    <div class="d-flex">
        <x-search-bar name="search" action="{{ route('companies.index') }}" placeholder="会社名" />
        <button class="btn btn-primary ms-auto h-25" onclick="window.location='{{ route('companies.create') }}'">+ 追加</button>
    </div>
    <hr>
    <x-pagination-info :paginator="$companies" />
    <table class="table table-hover mt-3">
        <colgroup>
            <col style="width: 18%;">
            <col style="width: 13%;">
            <col style="width: 13%;">
            <col style="width: 18%;">
            <col style="width: 13%;">
            <col style="width: 13%;">
            <col style="width: 12%;">
        </colgroup>
        <thead>
            <tr>
                <th scope="col" class="ps-5">会社名</th> <!--Company Name-->
                <th scope="col">担当者名</th> <!--Manager-->
                <th scope="col">電話番号</th> <!--Phone number-->
                <th scope="col">メールアドレス</th> <!--Email address-->
                <th scope="col">作成日時</th> <!--Create at-->
                <th scope="col">更新日時</th> <!--Update at-->
                <th scope="col">作成者</th> <!--Create by-->
            </tr>
        </thead>
        <tbody>
            @foreach ($companies as $company)
                <tr>
                    <td>{{ $company->company_name }}</td>
                    <td>{{ $company->manager_first_name }} {{ $company->manager_last_name }}</td>
                    <td>{{ $company->phone_number }}</td>
                    <td>{{ $company->email }}</td>
                    <td>{{ $company->created_at }}</td>
                    <td>{{ $company->updated_at }}</td>
                    <td>{{ $company->submitter?->fullname ?? 'Unknown' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <x-pagination :paginator="$companies" />
</div>
@endsection

@extends('layouts.app')

@section('title', 'Surveys')

@section('content')
    <h4>Surveys</h4>
    <pre id="userInfo"></pre>
    <form class="d-flex">
        <input class="form-control mt-2 ps-3 w-50" type="search" placeholder="案件名・会社名">
        <button class="btn ms-auto" type="submit">+ 追加</button>
    </form>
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

<!-- <script>
async function loadUser() {
    const token = localStorage.getItem("token");
    if (!token) {
        // chưa có token -> quay lại login
        window.location.href = '/login';
        return;
    }

    try {
        const res = await fetch('/api/me', {
            headers: {
                'Authorization': 'Bearer ' + token,
                'Accept': 'application/json'
            }
        });

        if (res.status === 401) {
            // token hết hạn hoặc không hợp lệ
            localStorage.removeItem('token');
            window.location.href = '/login';
            return;
        }

        const data = await res.json();
        document.getElementById("userData").textContent = JSON.stringify(data, null, 2);
    } catch (err) {
        document.getElementById("userData").textContent = "Không lấy được thông tin người dùng";
    }
}

document.getElementById("logoutBtn").addEventListener("click", function () {
    localStorage.removeItem("token");
    window.location.href = '/login';
});

loadUser();
</script> -->
@endsection

<style>
    form button.btn {
        background-color: #2993D0; 
        color: white;
    }
    .table thead th {
        color: #64707E;
    }
    #status {
        color: #C21010;
        background-color: #FFD9D9;
        border-radius: 20px;
    }
    td, th {
        vertical-align: middle;
    }
</style>
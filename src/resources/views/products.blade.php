@extends('layouts.app')
@section('css')
<link rel="stylesheet" href="{{ asset('css/products.css') }}">
@endsection

@section('content')
<div class="mogitate_heading">
    <h2>商品一覧</h2>
    <button class="add_button">商品を追加</button>
</div>

<form action="search-form" action="/products/search" method="get">
    @csrf
<div class="search_button">
    <div class="form_group-content">
                <div class="form_input--text">
                    <input class="search_form_item-input" type="text" name="merchandise" placeholder="商品名で検索" value=>
                </div>
            　

    <div class="search-form_button">
        <button class="search_form_button-submit" type="submit">
        検索
    </button>
    </div>
</form>
    
    
　　　

    <div class="display">
      <div class="display-content">
        低価格で表示
      </div>
      <select name="value_id" id="">
      <option value="">選択してください</option>
      </select>
    </div>
    


</div>



<div class="image-gallery">
    <div class="gallery-item">
        <img src="{{ asset('fruits-img/banana.png') }}" alt="バナナ" class="banana">
    <p class="image-caption">バナナ  　 ￥600</p>
    </div>
    <div class="gallery-item"><img src="{{ asset('fruits-img/grapes.png') }}" alt="ぶどう" class="grape">
    <p class="image-caption">ブドウ　   ￥1100</p>
</div>
    <div class="gallery-item">
        <img src="{{ asset('fruits-img/kiwi.png') }}" alt="キウイ" class="kiwi">
    <p class="image-caption">キウイ　￥800</p>
    </div>
    <div class="gallery-item">
        <img src="{{ asset('fruits-img/melon.png') }}" alt="メロン" class="melon">
    <p class="image-caption">メロン　￥900</p>
    </div>
    <div class="gallery-item">
        <img src="{{ asset('fruits-img/muscat.png') }}" alt="シャインマスカット" class="muscat">
        <p class="image-caption">
        シャインマスカット　  ￥1400
    　　</p>
    </div>
    
    <div class="gallery-item">
        <img src="{{ asset('fruits-img/orange.png') }}" alt="オレンジ" class="orange">
        <p class="image-caption">
        オレンジ　　￥850
    　　</p>
    </div>
    <div class="gallery-item">
        <img src="{{ asset('fruits-img/peach.png') }}" alt="ピーチ" class="peach">
        <p class="image-caption">
        ピーチ　　￥1000
    　　</p>
    </div>
    <div class="gallery-item">
        <img src="{{ asset('fruits-img/pineapple.png') }}" alt="パイナップル" class="pineapple">
        <p class="image-caption">
        パイナップル　￥800
    　　</p>
    </div>
    <div class="gallery-item">
        <img src="{{ asset('fruits-img/strawberry.png') }}" alt="ストロベリー" class="strawberry">
        <p class="image-caption">
        ストロベリー　￥1200
    　　</p>
    </div>
　　 <div class="gallery-item">
        <img src="{{ asset('fruits-img/watermelon.png') }}" alt="スイカ" class="strawberry">
        <p class="image-caption">
        スイカ　￥700
    　　</p>
    </div>

</div>
<table>
        <tbody>
                <tr>
                    <td>ID</td>
                    <td>タイトル</td>
                    <td>画像プレビュー</td>
                    <td>説明</td>
                    <td>
                        <a>詳細を見る</a>
                    </td>
                </tr>
        </tbody>
        <tfoot>
            <tr>
                <th>詳細をみる</th>
            </tr>
        </tfoot>
    </table>

@endsection
# testing-app-practice

## 概要
COACHTECH 教材 10-5-7: テスト - ハンズオン演習で作成した成果物です。
    1.phpunit.xmlファイルの書き換え
    2.テストファイルの生成
        (1)ユーザー作成テスト（正常系）
        (2)メールアドレス重複テスト（異常系）

## 使用技術
- PHP 8.5.5
- Laravel 10.50.2
- PHPUnit（テスト）
- Eloquent / Factory
- MySQL（データベース）
- Laravel Sail / Docker（開発環境）

## 学んだこと
- テストクラスの作成方法
- テストコードの実装方法
- テストの実行方法と結果の確認方法・内容
- 自分で書いたコードと模範解答のコードから以下の学びを得た
  - phpunit.xmlファイルの書き換え有無と書き換えた内容の意味
  - テストコードの記載位置は「「エラーが生じる直前」に記述することが重要」


## 動作確認
・「sail artisan test --filter UserTest」を実行し、下記の内容で正常終了を確認
実行結果
------------------------
   DEPR  Tests\Feature\UserTest
  ! user can be created → Constant PDO::MYSQL_ATTR_SSL_CA is deprecated since 8.5, use Pdo\Mysql::ATTR_SSL_CA i… 0.22s
  ! email must be unique → Constant PDO::MYSQL_ATTR_SSL_CA is deprecated since 8.5, use Pdo\Mysql::ATTR_SSL_CA…  0.02s

  Tests:    2 deprecated (2 assertions)
  Duration: 0.34s
-------------------
なお、実行結果に警告が生じているが、コーチに確認しこの結果で了承を得た。

## 開発の工夫
- 模範解答では「$this->expectException(\Illuminate\Database\QueryException::class);」と
  クラスを書いていたが、私は「use Illuminate\Database\QueryException; 」を利用し「$this->expectException(QueryException::class);」と記載した。

## 動作確認のスクショ
![テスト実行結果](result.png)

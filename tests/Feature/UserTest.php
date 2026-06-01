<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

use App\Models\User;  // 追記  User::factory() を使用するために必要
use Illuminate\Database\QueryException;  // 追記  QueryException(DBのエラー時には必須) を使用するために必要

class UserTest extends TestCase
{
    use RefreshDatabase;  // 追記  テストごとにデータベースをリセット

    // --------------------------------------------------
    // テスト1：ユーザー作成テスト（正常系）
    // --------------------------------------------------
    public function test_user_can_be_created(): void
    {
        // 1. 準備：ユーザーを作成
        $user = User::factory()->create([
            'name' => 'テストユーザー',
            'email' => 'test@example.com',
        ]);

        // 2. アクション：ユーザーが保存されていることを確認
        $this->assertDatabaseHas('users', [
            'name' => 'テストユーザー',
            'email' => 'test@example.com',
        ]);
    }

    // --------------------------------------------------
    // テスト2：メールアドレス重複テスト（異常系）
    // --------------------------------------------------
    public function test_email_must_be_unique(): void
    {
        // 異常系の検証の場合は発生確認のコードを一番最初に書くこと!!

        // 1. 一人目のユーザーを作成
        User::factory()->create(['email' => 'test@example.com']);

        // 2. emailフィールドにデータベース例外（QueryException）が発生することを確認を検証
        $this->expectException(QueryException::class);

        // 3. 二人目を同じメールアドレスでユーザーを作成しようとする
        User::factory()->create(['email' => 'test@example.com']);
    }
}

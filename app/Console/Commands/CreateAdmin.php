<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

/**
 * إنشاء أول أدمن بعد تشغيل المشروع من الصفر.
 *
 * القيم بتتاخد من ADMIN_NAME وADMIN_EMAIL وADMIN_PASSWORD لو موجودة في
 * البيئة، واللي ناقص بيتسأل عنه في الطرفية. مفيش كلمة سر ثابتة في الكود.
 *
 * لو البريد موجود أصلًا: الأمر بيرفض ويقف من غير ما يغير حاجة،
 * إلا لو اتشغل بـ --force أو وافقت على سؤال التأكيد، وساعتها الحساب
 * الموجود بيبقى أدمن وبتتحدث كلمة سره واسمه بالقيم المدخلة.
 */
class CreateAdmin extends Command
{
    protected $signature = 'sakani:create-admin {--force : تحديث حساب موجود بنفس البريد بدل الرفض}';

    protected $description = 'إنشاء حساب أدمن من متغيرات البيئة أو تفاعليًا';

    public function handle(): int
    {
        $interactive = $this->input->isInteractive();

        $name = env('ADMIN_NAME') ?: ($interactive ? $this->ask('اسم الأدمن') : null);
        $email = env('ADMIN_EMAIL') ?: ($interactive ? $this->ask('البريد الإلكتروني') : null);

        $password = env('ADMIN_PASSWORD');
        if (!$password && $interactive) {
            $password = $this->secret('كلمة السر (8 حروف على الأقل)');

            if ($password !== $this->secret('اكتب كلمة السر تاني للتأكيد')) {
                $this->error('كلمتين السر مش زي بعض، ما اتعملش حاجة.');

                return self::FAILURE;
            }
        }

        $validator = Validator::make(
            ['name' => $name, 'email' => $email, 'password' => $password],
            [
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'password' => 'required|string|min:8',
            ]
        );

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }
            $this->line('حط ADMIN_NAME وADMIN_EMAIL وADMIN_PASSWORD في البيئة، أو شغل الأمر تفاعليًا.');

            return self::FAILURE;
        }

        $user = User::where('email', $email)->first();

        if ($user && !$this->option('force')) {
            if (!$interactive || !$this->confirm("في حساب موجود بالبريد {$email}. أخليه أدمن وأغير كلمة سره؟", false)) {
                $this->error('البريد موجود أصلًا، ما اتغيرش حاجة. استخدم --force لو قصدك تحدث الحساب ده.');

                return self::FAILURE;
            }
        }

        $user ??= new User;
        $user->fill([
            'name' => $name,
            'email' => $email,
            'password' => $password, // موديل المستخدم بيخزنها مشفرة
            'role' => 'admin',
        ])->save();

        $this->info("الأدمن جاهز: {$email}");

        return self::SUCCESS;
    }
}

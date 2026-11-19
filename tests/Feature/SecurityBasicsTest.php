<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

final class SecurityBasicsTest extends TestCase
{
    public function test_csrf_token_is_required_on_web_post_routes(): void
    {
        // Laravel skips CSRF checks while the app env is "testing"; force the
        // production path so the middleware itself is exercised.
        $this->app->instance('env', 'production');

        $this->from('/ar')->post('/language/en')->assertStatus(419);

        $this->from('/ar')->withSession(['_token' => csrf_token()])
            ->post('/language/en', ['_token' => csrf_token()])
            ->assertRedirect('/ar');
    }

    public function test_named_rate_limiters_are_registered(): void
    {
        foreach (['login', 'otp', 'requests'] as $limiter) {
            $this->assertNotNull(RateLimiter::limiter($limiter), "Missing {$limiter} rate limiter.");
        }
    }

    public function test_repeated_failed_logins_are_rate_limited(): void
    {
        $credentials = [
            'email' => 'unknown.login@example.test',
            'password' => 'a-wrong-passphrase',
        ];

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->from('/login')->post($this->localRoute('login.store'), $credentials)
                ->assertSessionHas('error', __('messages.invalid_credentials'));
        }

        $this->from('/login')->post($this->localRoute('login.store'), $credentials)
            ->assertSessionHas('error', __('messages.too_many_attempts'));
    }

    public function test_no_demo_password_literals_are_checked_into_source_config_or_logs(): void
    {
        // Deliberately specific demo-credential literals. Generic digit runs
        // (e.g. a Crockford base32 alphabet) are not credentials.
        $forbidden = [
            'admin123', 'password123', 'admin@123', 'p@ssw0rd', 'secret123',
            'madar123', 'changeme', 'test1234', 'welcome123',
        ];

        $files = array_merge(
            $this->phpFilesIn(base_path('app')),
            $this->phpFilesIn(config_path()),
            $this->phpFilesIn(database_path()),
            $this->phpFilesIn(base_path('routes')),
            $this->filesByPattern(storage_path('logs'), '*.log'),
            [base_path('.env.example')]
        );

        $this->assertNotEmpty($files);

        foreach ($files as $file) {
            $contents = (string) file_get_contents($file);

            foreach ($forbidden as $secret) {
                $this->assertFalse(
                    str_contains(mb_strtolower($contents), $secret),
                    "Potential demo secret '{$secret}' found in ".str_replace(base_path(), '', $file)
                );
            }
        }

        $envExample = (string) file_get_contents(base_path('.env.example'));
        $this->assertStringContainsString('MADAR_ADMIN_PASSWORD=REPLACE_WITH_LOCAL_STRONG_PASSWORD', $envExample);
        $this->assertStringContainsString("env('MADAR_ADMIN_PASSWORD')", (string) file_get_contents(database_path('seeders/RolePermissionSeeder.php')));
    }

    /**
     * @return array<int, string>
     */
    private function phpFilesIn(string $directory): array
    {
        return $this->filesByPattern($directory, '*.php');
    }

    /**
     * @return array<int, string>
     */
    private function filesByPattern(string $directory, string $pattern): array
    {
        if (! is_dir($directory)) {
            return [];
        }

        $files = [];
        $iterator = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($directory, \FilesystemIterator::SKIP_DOTS));

        foreach ($iterator as $file) {
            if ($file->isFile() && fnmatch($pattern, $file->getFilename())) {
                $files[] = $file->getPathname();
            }
        }

        sort($files);

        return $files;
    }
}

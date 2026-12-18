<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login()
    {
        return view('auth.login');
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            $intended = $request->session()->pull('url.intended', route('dashboard'));

            return redirect()->to($this->withAppPort($intended));
        }

        return back()
            ->withErrors(['email' => 'Ma`lumotlar xato kiritildi.'])
            ->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    /**
     * Lokal OSPanel proksi Host portini kesib yuboradi, shuning uchun
     * session'dagi intended URL portsiz (80-port deb) saqlangan bo'ladi.
     * APP_URL da aniq port bo'lsa va host mos kelsa, portni tiklaymiz.
     * Xostingda APP_URL portsiz — bu metod URLni o'zgartirmaydi.
     */
    protected function withAppPort(string $url): string
    {
        $appUrl = config('app.url');
        if (! is_string($appUrl) || $appUrl === '') {
            return $url;
        }

        $appPort = parse_url($appUrl, PHP_URL_PORT);
        if (! $appPort) {
            return $url;
        }

        $parts = parse_url($url);
        if (($parts['host'] ?? null) !== parse_url($appUrl, PHP_URL_HOST)) {
            return $url;
        }

        if (isset($parts['port']) && (int) $parts['port'] === (int) $appPort) {
            return $url;
        }

        if (isset($parts['port']) && ! in_array((int) $parts['port'], [80, 443], true)) {
            return $url;
        }

        $scheme = parse_url($appUrl, PHP_URL_SCHEME) ?: ($parts['scheme'] ?? 'http');
        $rebuilt = $scheme.'://'.$parts['host'].':'.$appPort.($parts['path'] ?? '');

        if (isset($parts['query'])) {
            $rebuilt .= '?'.$parts['query'];
        }
        if (isset($parts['fragment'])) {
            $rebuilt .= '#'.$parts['fragment'];
        }

        return $rebuilt;
    }
}

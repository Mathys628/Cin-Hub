<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;


class PasswordResetLinkController extends Controller
{

    public function create() {
        return view('auth.forgot-password');
    }


    public function store(Request $request): RedirectResponse {

        // Validation des informations
        $this->validateRequest($request);

        //Validation avant envoi
        $this->beforeSendingResetLink($request);

        // Envoi du lien de réinitialisation
        $status = Password::sendResetLink(
            $request->only('email')
        );

        // Logique après envoi
        $this->afterSendingResetLink($request, $status);

        return $status === Password::RESET_LINK_SENT
            ? redirect(route('home'))
                ->with('alert.type', 'success')
                ->with('alert.message', "Un message vient de vous être transmis")
            : back()->withInput($request->only('email'))
                ->with('alert.type', 'error')
                ->with('alert.message', "Nous n'avons pas pu vous envoyer le mail de réinitialisation : " . __($status));
    }


    protected function validateRequest($request) {
        // Validation personnalisée
        $validator = Validator::make($request->all(), [
            'email' => ['required', 'email', 'exists:users,email'],
        ], [
            'email.exists' => 'Aucun compte n\'est associé à cette adresse email.',
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }
    }

    protected function beforeSendingResetLink($request): void {
        // Logique personnalisée avant envoi
        // Par exemple : logging, limitation de taux, vérifications supplémentaires

        Log::info('Demande de réinitialisation de mot de passe', [
            'email' => $request->email,
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent()
        ]);

        // Vérifier si l'utilisateur n'a pas fait trop de demandes récemment
        $this->checkRateLimit($request);
    }


    protected function checkRateLimit($request) {
        $key = 'password_reset_' . $request->email;

        if (\Cache::has($key)) {
            throw ValidationException::withMessages([
                'email' => ['Vous avez déjà demandé un lien de réinitialisation récemment. Veuillez attendre.']
            ]);
        }

        // Bloquer pour 5 minutes
        \Cache::put($key, true, now()->addMinutes(5));
    }


    protected function afterSendingResetLink($request, $status) {
        // Logique après envoi
        if ($status == Password::RESET_LINK_SENT) {
            Log::info('Lien de réinitialisation envoyé avec succès', [
                'email' => $request->email
            ]);
        } else {
            Log::warning('Échec envoi lien réinitialisation', [
                'email' => $request->email,
                'status' => $status
            ]);
        }
    }

}

<x-mail::message>
# Bonjour {{ $user->name }},

Votre compte a été créé. Ci-dessous, vos identifiants de connection :

- **Email :** {{ $user->email }}
- **Mot de passe temporaire :** `{{ $plainPassword }}`

<x-mail::button :url="route('front.login')">
Se connecter
</x-mail::button>

Pensez à modifier votre mot de passe dès votre première connexion.

Cordialement,<br>
{{ config('app.name') }}
</x-mail::message>

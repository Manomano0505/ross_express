<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <meta name="x-apple-disable-message-reformatting">
  <title>Création de votre compte Ross Express</title>
</head>
<body style="margin:0;padding:0;background:#f8f9fa;">
  <div style="display:none;max-height:0;overflow:hidden;opacity:0;color:transparent;">
    Votre compte Ross Express a été créé avec succès. Voici vos informations de connexion.
  </div>

  <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background:#f8f9fa;">
    <tr>
      <td align="center" style="padding:28px 16px;">

        <table role="presentation" width="640" cellspacing="0" cellpadding="0" border="0"
               style="width:640px;max-width:100%;background:#ffffff;border-radius:18px;overflow:hidden;box-shadow:0 10px 30px rgba(2,6,23,.10);border:1px solid rgba(2,6,23,.08);">

          <tr>
            <td style="padding:0;">
              <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                <tr>
                  <td style="padding:22px 22px 18px 22px;background:linear-gradient(135deg,#ff8f29 0%,#ffb25f 45%,#e6f0ff 100%);">
                    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                      <tr>
                        <td align="left" style="vertical-align:middle;">
                          <div style="font-family:Segoe UI,Arial,sans-serif;font-weight:900;font-size:18px;color:#111;">Ross Express</div>
                          <div style="font-family:Segoe UI,Arial,sans-serif;font-weight:700;font-size:13px;color:rgba(17,17,17,.75);">Création de compte — Accès confirmé</div>
                        </td>
                        <td align="right" style="vertical-align:middle;">
                          <div style="display:inline-block;padding:8px 12px;border-radius:999px;background:rgba(255,255,255,.70);border:1px solid rgba(2,6,23,.10);font-family:Segoe UI,Arial,sans-serif;font-weight:800;font-size:12px;color:#064eb6;">
                            🎉 Compte créé avec succès
                          </div>
                        </td>
                      </tr>
                    </table>
                  </td>
                </tr>
              </table>
            </td>
          </tr>

          <tr>
            <td style="padding:22px 22px 8px 22px;">
              <div style="font-family:Segoe UI,Arial,sans-serif;font-size:20px;line-height:1.25;font-weight:900;color:#0f172a;">Bienvenue {{$user['name']}},</div>
              <div style="height:10px;line-height:10px;font-size:10px;">&nbsp;</div>
              <div style="font-family:Segoe UI,Arial,sans-serif;font-size:14px;line-height:1.6;color:#334155;">
                Votre compte utilisateur a été créé avec succès sur la plateforme Ross Express.
                Vous pouvez maintenant vous connecter et accéder à votre espace personnel.
              </div>

              <div style="height:16px;line-height:16px;font-size:16px;">&nbsp;</div>

              <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0"
                     style="background:#fff3e8;border:1px solid rgba(255,143,41,.25);border-radius:16px;">
                <tr>
                  <td style="padding:16px 16px;">
                    <div style="font-family:Segoe UI,Arial,sans-serif;font-size:13px;font-weight:900;color:#7a3a00;">Vos informations de connexion</div>
                    <div style="height:10px;line-height:10px;font-size:10px;">&nbsp;</div>

                    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                      <tr>
                        <td style="width:120px;padding:6px 0;font-family:Segoe UI,Arial,sans-serif;font-size:13px;color:#334155;font-weight:800;">Email:</td>
                        <td style="padding:6px 0;font-family:Segoe UI,Arial,sans-serif;font-size:13px;color:#0f172a;font-weight:800;">{{$user['email']}}</td>
                      </tr>
                      <tr>
                        <td style="width:120px;padding:6px 0;font-family:Segoe UI,Arial,sans-serif;font-size:13px;color:#334155;font-weight:800;">Mot de passe:</td>
                        <td style="padding:6px 0;font-family:Segoe UI,Arial,sans-serif;font-size:13px;color:#0f172a;font-weight:900;">{{$user['password']}}</td>
                      </tr>
                    </table>

                    <div style="height:10px;line-height:10px;font-size:10px;">&nbsp;</div>
                    <div style="font-family:Segoe UI,Arial,sans-serif;font-size:12px;line-height:1.5;color:#475569;">
                      Pour des raisons de sécurité, nous vous recommandons de modifier votre mot de passe après votre première connexion.
                    </div>
                  </td>
                </tr>
              </table>

              <div style="height:16px;line-height:16px;font-size:16px;">&nbsp;</div>

              <table role="presentation" cellspacing="0" cellpadding="0" border="0">
                <tr>
                  <td align="left">
                    <a href="{{ route('login') }}"
                       style="display:inline-block;background:linear-gradient(135deg,#ff8f29 0%,#ffb25f 100%);color:#111;text-decoration:none;font-family:Segoe UI,Arial,sans-serif;font-size:14px;font-weight:900;padding:12px 18px;border-radius:14px;box-shadow:0 10px 26px rgba(255,143,41,.25);">
                      Se connecter à mon compte
                    </a>
                  </td>
                  <td style="width:10px;">&nbsp;</td>
                  <td align="left">
                    <a href="#"
                       style="display:inline-block;background:#ffffff;color:#064eb6;text-decoration:none;font-family:Segoe UI,Arial,sans-serif;font-size:14px;font-weight:900;padding:12px 18px;border-radius:14px;border:1px solid rgba(6,78,182,.25);">
                      Contacter le support
                    </a>
                  </td>
                </tr>
              </table>

              <div style="height:18px;line-height:18px;font-size:18px;">&nbsp;</div>

              <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0"
                     style="background:#e6f0ff;border:1px solid rgba(6,78,182,.18);border-radius:16px;">
                <tr>
                  <td style="padding:16px 16px;">
                    <div style="font-family:Segoe UI,Arial,sans-serif;font-size:13px;font-weight:900;color:#0b3a86;">Prochaines étapes</div>
                    <div style="height:10px;line-height:10px;font-size:10px;">&nbsp;</div>
                    <div style="font-family:Segoe UI,Arial,sans-serif;font-size:13px;line-height:1.7;color:#0f172a;">
                      1) Connectez-vous à votre espace personnel<br>
                      2) Complétez votre profil si nécessaire<br>
                      3) Commencez à utiliser nos services en toute simplicité
                    </div>
                  </td>
                </tr>
              </table>

            </td>
          </tr>

          <tr>
            <td style="padding:16px 22px 22px 22px;">
              <div style="font-family:Segoe UI,Arial,sans-serif;font-size:12px;line-height:1.6;color:#64748b;">
                Si vous n’êtes pas à l’origine de cette inscription, veuillez contacter immédiatement notre support.
              </div>
              <div style="height:10px;line-height:10px;font-size:10px;">&nbsp;</div>
              <div style="font-family:Segoe UI,Arial,sans-serif;font-size:12px;color:#64748b;">
                © {{date('Y')}} Ross Express — Cotonou, Bénin
              </div>
            </td>
          </tr>

        </table>

      </td>
    </tr>
  </table>
</body>
</html>
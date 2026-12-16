<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Bem-vindo à Newsletter</title>
</head>
<body style="margin: 0; padding: 0; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif; background-color: #0f172a;">
    <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="background-color: #0f172a;">
        <tr>
            <td style="padding: 40px 20px;">
                <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="600" style="margin: 0 auto; max-width: 600px;">

                    <!-- Header with Logo -->
                    <tr>
                        <td style="text-align: center; padding-bottom: 40px;">
                            <img src="https://devafora.com/images/logo_blue.png" alt="DevAfora" style="width: 200px; height: auto; margin-bottom: 20px; display: block; margin-left: auto; margin-right: auto;">
                            <h1 style="font-size: 28px; font-weight: bold; margin: 20px 0 10px; color: #60a5fa;">
                                Bem-vindo ao DevAfora! 🎉
                            </h1>
                            <p style="font-size: 16px; color: #94a3b8; margin: 0;">
                                Você acaba de se juntar a uma comunidade incrível
                            </p>
                        </td>
                    </tr>

                    <!-- Content Card -->
                    <tr>
                        <td style="background-color: #1e293b; border: 1px solid #334155; border-radius: 16px; padding: 30px;">
                            <p style="font-size: 18px; margin: 0 0 20px; color: #f1f5f9; font-weight: 500;">
                                Olá{{ $subscription->name ? ', ' . $subscription->name : '' }}!
                            </p>

                            <p style="font-size: 16px; line-height: 1.6; color: #cbd5e1; margin: 0 0 20px;">
                                Boas-vindas à newsletter do <strong style="color: #60a5fa;">DevAfora</strong>!
                                Aqui eu compartilho o que uso, estudo e testo no dia a dia como desenvolvedor.
                            </p>

                            <p style="font-size: 16px; line-height: 1.6; color: #cbd5e1; margin: 0 0 20px;">
                                A partir de agora, você vai receber na sua caixa de entrada:
                            </p>

                            <!-- Benefits List -->
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="margin: 20px 0;">
                                <tr>
                                    <td style="padding: 10px 0;">
                                        <span style="color: #3b82f6; font-weight: bold; font-size: 18px; margin-right: 10px;">✓</span>
                                        <span style="color: #e2e8f0; font-size: 16px;"><strong>Ecossistema PHP:</strong> Symfony, Laravel e Swoole, com exemplos práticos</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 10px 0;">
                                        <span style="color: #3b82f6; font-weight: bold; font-size: 18px; margin-right: 10px;">✓</span>
                                        <span style="color: #e2e8f0; font-size: 16px;"><strong>AI Engineering:</strong> LangChain, Rig com Rust e testes com novos modelos</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 10px 0;">
                                        <span style="color: #3b82f6; font-weight: bold; font-size: 18px; margin-right: 10px;">✓</span>
                                        <span style="color: #e2e8f0; font-size: 16px;"><strong>Agentes no dia a dia:</strong> como eu uso agentes de IA no meu trabalho, o que funciona e o que não funciona</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 10px 0;">
                                        <span style="color: #3b82f6; font-weight: bold; font-size: 18px; margin-right: 10px;">✓</span>
                                        <span style="color: #e2e8f0; font-size: 16px;"><strong>Arquitetura de software:</strong> Domain-Driven Design, boas práticas e decisões de projeto</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 10px 0;">
                                        <span style="color: #3b82f6; font-weight: bold; font-size: 18px; margin-right: 10px;">✓</span>
                                        <span style="color: #e2e8f0; font-size: 16px;"><strong>TypeScript e Node.js:</strong> experiência prática de quem já trabalhou com essas stacks</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 10px 0;">
                                        <span style="color: #3b82f6; font-weight: bold; font-size: 18px; margin-right: 10px;">✓</span>
                                        <span style="color: #e2e8f0; font-size: 16px;"><strong>Golang e Rust:</strong> meus aprendizados enquanto exploro essas linguagens</span>
                                    </td>
                                </tr>
                            </table>

                            <p style="font-size: 16px; line-height: 1.6; color: #cbd5e1; margin: 20px 0;">
                                Enquanto isso, que tal conhecer nossos últimos posts?
                            </p>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="text-align: center; padding-top: 30px; border-top: 1px solid #334155; margin-top: 30px;">
                            <!-- Social Links -->
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="margin: 20px 0;">
                                <tr>
                                    <td style="text-align: center;">
                                        <a href="https://www.youtube.com/@devafora" style="display: inline-block; margin: 0 10px; color: #94a3b8; text-decoration: none; font-size: 14px;">YouTube</a>
                                        <a href="https://www.instagram.com/lucassahdo" style="display: inline-block; margin: 0 10px; color: #94a3b8; text-decoration: none; font-size: 14px;">Instagram</a>
                                        <a href="https://www.tiktok.com/@lucassahdo" style="display: inline-block; margin: 0 10px; color: #94a3b8; text-decoration: none; font-size: 14px;">TikTok</a>
                                        <a href="https://x.com/sahdoio" style="display: inline-block; margin: 0 10px; color: #94a3b8; text-decoration: none; font-size: 14px;">X</a>
                                        <a href="https://www.linkedin.com/in/lucassahdo/" style="display: inline-block; margin: 0 10px; color: #94a3b8; text-decoration: none; font-size: 14px;">LinkedIn</a>
                                        <a href="https://github.com/sahdoio" style="display: inline-block; margin: 0 10px; color: #94a3b8; text-decoration: none; font-size: 14px;">GitHub</a>
                                    </td>
                                </tr>
                            </table>

                            <p style="font-size: 14px; color: #64748b; margin: 10px 0;">
                                DevAfora - Desenvolvimento Web de Qualidade<br>
                                <a href="https://devafora.com" style="color: #3b82f6; text-decoration: none;">devafora.com</a>
                            </p>

                            <p style="margin-top: 20px; font-size: 12px; color: #64748b;">
                                Você está recebendo este e-mail porque se inscreveu na nossa newsletter.<br>
                                E-mail enviado para: {{ $subscription->email }}
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>

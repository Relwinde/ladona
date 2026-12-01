{{-- Invites guests arriving on the shop to create an account to follow their orders.
     Closing it is remembered in localStorage for 1 hour. Include it for guests only. --}}
<div class="signup-popup"
     wire:ignore
     x-data="{
         open: false,
         storageKey: 'ladona_signup_popup_dismissed_at',
         hiddenForMs: 60 * 60 * 1000, // 1 hour
         init() {
             let dismissedAt = 0;
             try { dismissedAt = Number(localStorage.getItem(this.storageKey)) || 0; } catch (e) {}
             if (Date.now() - dismissedAt < this.hiddenForMs) return;

             setTimeout(() => {
                 this.open = true;
                 this.$nextTick(() => this.$refs.primary?.focus());
             }, 1500);
         },
         remember() {
             try { localStorage.setItem(this.storageKey, String(Date.now())); } catch (e) {}
         },
         close() {
             this.remember();
             this.open = false;
         },
     }"
     x-on:keydown.escape.window="open && close()">

    <div class="signup-popup__backdrop" x-show="open" x-cloak x-transition.opacity x-on:click="close()"></div>

    <div class="signup-popup__dialog" role="dialog" aria-modal="true" aria-labelledby="signup-popup-title"
         x-show="open" x-cloak
         x-transition:enter="signup-popup--enter" x-transition:enter-start="signup-popup--from"
         x-transition:leave="signup-popup--leave" x-transition:leave-end="signup-popup--from">

        <div class="signup-popup__head">
            <button type="button" class="signup-popup__close" aria-label="Fermer" x-on:click="close()">
                <i class="far fa-times"></i>
            </button>
            <span class="signup-popup__icon"><i class="fa-solid fa-bag-shopping"></i></span>
            <h2 id="signup-popup-title" class="signup-popup__title">Suivez vos achats</h2>
            <p class="signup-popup__subtitle">Créez votre compte La Dona en une minute.</p>
        </div>

        <div class="signup-popup__body">
            <ul class="signup-popup__benefits">
                <li><i class="fa-solid fa-clock-rotate-left"></i> L’historique de toutes vos commandes</li>
                <li><i class="fa-solid fa-truck-fast"></i> Le suivi du statut de chaque commande</li>
                <li><i class="fa-solid fa-bolt"></i> Vos informations pré-remplies à la commande</li>
            </ul>

            <div class="signup-popup__actions">
                <a href="{{ route('auth.register.view') }}" class="th-btn" x-ref="primary" x-on:click="remember()">
                    <i class="fa-regular fa-user-plus me-2"></i>Créer mon compte
                </a>
                <a href="{{ route('auth.login.view') }}" class="th-btn style2" x-on:click="remember()">
                    J’ai déjà un compte
                </a>
            </div>

            <button type="button" class="signup-popup__skip" x-on:click="close()">Continuer sans compte</button>
        </div>
    </div>
</div>

@once
    <style>
        [x-cloak] { display: none !important; }

        .signup-popup__backdrop {
            position: fixed;
            inset: 0;
            z-index: 100000;
            background: rgba(13, 13, 13, .6);
            backdrop-filter: blur(2px);
        }
        .signup-popup__dialog {
            position: fixed;
            z-index: 100001;
            top: 50%;
            left: 50%;
            width: min(440px, calc(100% - 32px));
            max-height: calc(100% - 32px);
            overflow-y: auto;
            transform: translate(-50%, -50%);
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, .35);
        }
        .signup-popup--enter,
        .signup-popup--leave {
            transition: opacity .25s ease, transform .25s ease;
        }
        .signup-popup--from {
            opacity: 0;
            transform: translate(-50%, -45%) scale(.96);
        }

        .signup-popup__head {
            position: relative;
            padding: 28px 24px 22px;
            text-align: center;
            color: #fff;
            border-radius: 16px 16px 0 0;
            border-bottom: 3px solid #ffd27a;
            background-image: linear-gradient(135deg,
                color-mix(in srgb, var(--theme-color) 60%, #000),
                var(--theme-color),
                color-mix(in srgb, var(--theme-color) 65%, #ff4fa3));
        }
        .signup-popup__close {
            position: absolute;
            top: 12px;
            right: 12px;
            width: 34px;
            height: 34px;
            border: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, .18);
            color: #fff;
            line-height: 34px;
        }
        .signup-popup__close:hover {
            background: rgba(255, 255, 255, .32);
        }
        .signup-popup__icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 58px;
            height: 58px;
            margin-bottom: 12px;
            border-radius: 50%;
            font-size: 24px;
            color: color-mix(in srgb, var(--theme-color) 60%, #000);
            background-image: linear-gradient(135deg, #ffd27a, #f2a74b);
            box-shadow: 0 6px 18px rgba(0, 0, 0, .25);
        }
        .signup-popup__title {
            margin: 0 0 6px;
            color: #fff;
            font-size: 28px;
        }
        .signup-popup__subtitle {
            margin: 0;
            color: rgba(255, 255, 255, .9);
        }

        .signup-popup__body {
            padding: 22px 24px 20px;
        }
        .signup-popup__benefits {
            margin: 0 0 22px;
            padding: 0;
            list-style: none;
        }
        .signup-popup__benefits li {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 7px 0;
            color: var(--title-color);
        }
        .signup-popup__benefits i {
            width: 30px;
            height: 30px;
            flex: 0 0 30px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-size: 13px;
            color: var(--theme-color);
            background: color-mix(in srgb, var(--theme-color) 12%, #fff);
        }
        .signup-popup__actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .signup-popup__actions .th-btn {
            width: 100%;
            text-align: center;
        }
        .signup-popup__skip {
            display: block;
            margin: 14px auto 0;
            border: 0;
            background: none;
            color: var(--body-color);
            font-size: 14px;
            text-decoration: underline;
        }
        .signup-popup__skip:hover {
            color: var(--theme-color);
        }

        @media (prefers-reduced-motion: reduce) {
            .signup-popup--enter,
            .signup-popup--leave {
                transition: none;
            }
        }
    </style>
@endonce

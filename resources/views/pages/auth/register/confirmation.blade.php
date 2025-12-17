<x-guest-layout
    title="Confirmation"
    no-header
    x-data="{ 
        email: '{{ $email }}',
        uuid: '{{ $uuid }}' 
    }"
>
    <div class="flex items-center justify-center w-full min-h-screen bg-surface-100">
        <x-stack class="gap-y-8">
            <img src='{{ asset('images/email-confirmation.svg') }} '>
            <x-stack class="space-y-5">
                <span class="text-4xl font-semibold text-primary">Konfirmasi Email</span>
                <p>Kami telah mengirimkan pesan ke alamat email <span
                        class="text-accent-100">{{ $email }}</span>
                    sebagai bentuk<br> validasi dari alamat email kamu. Silahkan cek pesan yang kami
                    kirim pada email
                    kamu<br> lalu tekan tombol konfirmasi yang ada pada pesan tersebut untuk
                    menyelesaikan proses<br>
                    registrasi</p>
            </x-stack>
            <x-group class="items-center space-x-3">
                <x-button
                    id="resendButton"
                    class=" bg-surface-300 w-36 h-11"
                    x-on:click="() => {
                        $wire.resendEmailVerification(email, uuid);
                    }"
                >
                    Kirim ulang pesan
                </x-button>
                <span
                    id="timer"
                    class="text-2xl font-semibold text-surface-300"
                >3:00</span>
            </x-group>
        </x-stack>
    </div>

    <x-slot name="scripts">
        <script>
            let minutes = 3;
            let seconds = 0;
            let timer = setInterval(function() {
                if (seconds === 0) {
                    if (minutes === 0) {
                        clearInterval(timer);
                        document.getElementById("resendButton").removeAttribute("disabled");
                        resendButton.classList.remove("bg-surface-300");
                        resendButton.classList.add("bg-primary");
                        return;
                    }
                    minutes--;
                    seconds = 59;
                } else {
                    seconds--;
                }
                document.getElementById("timer").innerHTML =
                    `${minutes}:${seconds < 10 ? '0' + seconds : seconds}`;
            }, 1000);
        </script>
    </x-slot>

</x-guest-layout>

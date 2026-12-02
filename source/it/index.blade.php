---
title: Home
language: it
show_title: false
---
@extends('_layouts.main')

@section('body')
    <div class="home-hero">
        <div class="container mx-auto home-hero-inner">
            <img src="/assets/images/foto.jpg" class="home-portrait" alt="Ritratto di Lorenzo">
            <h2>Sono Lorenzo.<br>Risolvo problemi.</h2>
        </div>
    </div>
    <div class="container mx-auto grid grid-cols-1 sm:grid-cols-3 sm:gap-4 px-2">

        <x-box title="Analisi e progettazione">
            <x-p>
                Un processo complicato, attività ripetitive, informazioni difficili da gestire: spesso un buon
                software può semplificare il lavoro di ogni giorno.
            </x-p>
            <x-p>
                Analizzo con te le tue esigenze e ti aiuto a trovare la soluzione più adatta, scegliendo tra gli
                strumenti già disponibili o progettandone uno nuovo.
            </x-p>
            <x-p>
                Porto con me oltre dieci anni di esperienza nell'informatizzazione di processi industriali e burocratici.
            </x-p>
        </x-box>

        <x-box title="Realizzazione di software">
            <x-p>
                Realizzo applicazioni web pensate per le persone che le useranno
                e per il lavoro che dovranno svolgere.
            </x-p>
            <x-p>
                La mia esperienza nello sviluppo web mi permette di creare software facile da usare su computer e
                dispositivi mobili, ben documentato e semplice da mantenere nel tempo.
            </x-p>
        </x-box>

        <x-box title="Consulenza">
            <x-p>
                Hai un progetto informatico da avviare o portare avanti? Posso aiutarti a mettere a fuoco le idee,
                pianificare il lavoro e preparare la documentazione necessaria.
            </x-p>
            <x-p>
                Affianco anche il tuo team nelle attività più delicate, per affrontarle con maggiore chiarezza e
                scegliere come procedere.
            </x-p>
        </x-box>
    </div>
@endsection

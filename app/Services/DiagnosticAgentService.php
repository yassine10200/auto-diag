<?php

namespace App\Services;

use App\Models\ChatMessage;
use App\Models\Diagnostic;
use App\Models\RepairEstimation;
use Illuminate\Support\Str;

/**
 * Rule-based AI diagnostic agent that asks questions and produces repair estimations.
 * Designed for PFE demonstration without external API dependencies.
 */
class DiagnosticAgentService
{
    /** @var array<string, array<string, mixed>> */
    protected array $knowledgeBase = [
        'engine' => [
            'label' => 'moteur',
            'keywords' => ['engine', 'moteur', 'stall', 'calage', 'knock', 'frappe', 'overheat', 'surchauffe', 'smoke', 'fumée', 'oil', 'huile'],
            'questions' => [
                'Le témoin moteur s\'allume-t-il sur le tableau de bord ?',
                'Quand le problème a-t-il commencé (soudainement ou progressivement) ?',
                'Entendez-vous des bruits inhabituels (cliquetis, cognements) lorsque le moteur tourne ?',
                'Avez-vous remarqué de la fumée à l\'échappement ? Si oui, de quelle couleur ?',
            ],
            'causes' => 'Causes possibles : bougies d\'allumage usées, bobines d\'allumage défectueuses, niveau d\'huile bas, défaillance du système de refroidissement ou problème d\'injection de carburant.',
            'difficulty' => 'medium',
            'price_min' => 150,
            'price_max' => 1200,
        ],
        'brakes' => [
            'label' => 'freins',
            'keywords' => ['brake', 'frein', 'squeal', 'grincement', 'vibration', 'pedal', 'pédale', 'abs'],
            'questions' => [
                'Entendez-vous des grincements ou des frottements lors du freinage ?',
                'La pédale de frein est-elle molle ou spongieuse ?',
                'Le volant vibre-t-il lorsque vous freinez à grande vitesse ?',
            ],
            'causes' => 'Causes possibles : plaquettes usées, disques voilés, liquide de frein bas ou capteur ABS défectueux.',
            'difficulty' => 'easy',
            'price_min' => 80,
            'price_max' => 450,
        ],
        'battery' => [
            'label' => 'batterie',
            'keywords' => ['battery', 'batterie', 'start', 'démarrage', 'won\'t start', 'démarre pas', 'electrical', 'électrique', 'lights dim'],
            'questions' => [
                'Le moteur démarre-t-il lentement ou ne démarre-t-il pas du tout ?',
                'Les voyants du tableau de bord sont-ils faibles ou clignotants ?',
                'Quel âge a la batterie (si vous le savez) ?',
            ],
            'causes' => 'Causes possibles : batterie déchargée ou faible, alternateur défectueux, bornes corrodées ou démarreur en panne.',
            'difficulty' => 'easy',
            'price_min' => 60,
            'price_max' => 350,
        ],
        'transmission' => [
            'label' => 'transmission',
            'keywords' => ['transmission', 'boîte', 'gear', 'vitesse', 'slip', 'patine', 'shift', 'passage'],
            'questions' => [
                'Le véhicule est-il à transmission automatique ou manuelle ?',
                'Les vitesses patinent-elles ou hésitent-elles lors des passages ?',
                'Remarquez-vous une odeur de brûlé ou des fuites de liquide sous le véhicule ?',
            ],
            'causes' => 'Causes possibles : niveau de liquide de transmission bas, embrayage usé (manuel), défaillance du solénoïde ou dommage interne à la transmission.',
            'difficulty' => 'hard',
            'price_min' => 200,
            'price_max' => 3500,
        ],
        'suspension' => [
            'label' => 'suspension',
            'keywords' => ['suspension', 'shock', 'amortisseur', 'bounce', 'clunk', 'steering', 'direction', 'alignment'],
            'questions' => [
                'Ressentez-vous des rebonds excessifs sur les bosses ?',
                'Entendez-vous des claquements en tournant ou en passant sur des nids-de-poule ?',
                'Le véhicule tire-t-il d\'un côté ?',
            ],
            'causes' => 'Causes possibles : amortisseurs usés, bras de suspension endommagés, rotule usée ou problème de géométrie des roues.',
            'difficulty' => 'medium',
            'price_min' => 120,
            'price_max' => 900,
        ],
        'ac' => [
            'label' => 'climatisation',
            'keywords' => ['ac', 'climatisation', 'air conditioning', 'cold', 'froid', 'heat', 'chauffage', 'hvac'],
            'questions' => [
                'La climatisation souffle-t-elle de l\'air tiède ou pas d\'air du tout ?',
                'Quand avez-vous rechargé le gaz réfrigérant pour la dernière fois ?',
                'Y a-t-il une odeur inhabituelle provenant des bouches d\'aération ?',
            ],
            'causes' => 'Causes possibles : fuite de réfrigérant, compresseur défectueux, filtre d\'habitable obstrué ou clapet de régulation défaillant.',
            'difficulty' => 'medium',
            'price_min' => 100,
            'price_max' => 800,
        ],
    ];

    public function startSession(Diagnostic $diagnostic): ChatMessage
    {
        $greeting = "Bonjour ! Je suis AI Diag, votre assistant de diagnostic automobile. "
            ."Décrivez le problème que vous rencontrez avec votre véhicule "
            ."(symptômes, bruits, quand cela se produit, etc.). Je poserai des questions complémentaires et fournirai une estimation.";

        return $this->storeMessage($diagnostic, 'assistant', $greeting, ['phase' => 'greeting']);
    }

    public function processUserMessage(Diagnostic $diagnostic, string $userMessage): ChatMessage
    {
        $this->storeMessage($diagnostic, 'user', $userMessage);

        $conversation = $diagnostic->chatMessages()->pluck('content', 'role')->toArray();
        $allUserText = strtolower(
            $diagnostic->chatMessages()->where('role', 'user')->pluck('content')->implode(' ')
        );

        $category = $this->detectCategory($allUserText);
        $askedCount = $diagnostic->chatMessages()
            ->where('role', 'assistant')
            ->where('content', 'like', '%?%')
            ->count();

        $metadata = ['category' => $category, 'phase' => 'diagnosis'];

        if ($category && $askedCount < 4) {
            $questions = $this->knowledgeBase[$category]['questions'];
            $questionIndex = min($askedCount - 1, count($questions) - 1);
            if ($askedCount <= count($questions)) {
                $response = $questions[max(0, $questionIndex)];
                if ($askedCount === 1) {
                    $label = $this->knowledgeBase[$category]['label'] ?? $category;
                    $response = "Merci pour les détails. D\'après votre description, cela semble concerner le système de {$label}. ".$response;
                }
            } else {
                $response = $this->generateFinalReport($diagnostic, $category);
                $metadata['phase'] = 'completed';
            }
        } elseif (! $category && $askedCount < 2) {
            $response = 'Pouvez-vous donner plus de détails ? Par exemple : quand le problème survient-il, y a-t-il des voyants, des bruits, des odeurs ou des fuites ?';
        } else {
            $category = $category ?? 'engine';
            $response = $this->generateFinalReport($diagnostic, $category);
            $metadata['phase'] = 'completed';
        }

        return $this->storeMessage($diagnostic, 'assistant', $response, $metadata);
    }

    protected function detectCategory(string $text): ?string
    {
        $bestCategory = null;
        $bestScore = 0;

        foreach ($this->knowledgeBase as $key => $data) {
            $score = 0;
            foreach ($data['keywords'] as $keyword) {
                if (str_contains($text, strtolower($keyword))) {
                    $score++;
                }
            }
            if ($score > $bestScore) {
                $bestScore = $score;
                $bestCategory = $key;
            }
        }

        return $bestScore > 0 ? $bestCategory : null;
    }

    protected function generateFinalReport(Diagnostic $diagnostic, string $category): string
    {
        $kb = $this->knowledgeBase[$category];
        $difficulty = $kb['difficulty'];
        $priceMin = $kb['price_min'];
        $priceMax = $kb['price_max'];

        // Adjust price based on vehicle year if available
        if ($diagnostic->vehicle) {
            $age = now()->year - $diagnostic->vehicle->year;
            if ($age > 10) {
                $priceMin = (int) ($priceMin * 1.15);
                $priceMax = (int) ($priceMax * 1.2);
            }
        }

        RepairEstimation::updateOrCreate(
            ['diagnostic_id' => $diagnostic->id],
            [
                'possible_causes' => $kb['causes'],
                'difficulty' => $difficulty,
                'price_min' => $priceMin,
                'price_max' => $priceMax,
                'notes' => 'Estimation générée par AI Diag en fonction des symptômes rapportés. Le prix final nécessite une inspection en atelier.',
            ]
        );

        $symptomSummary = Str::limit(
            $diagnostic->chatMessages()->where('role', 'user')->pluck('content')->implode(' | '),
            500
        );

        $label = $kb['label'] ?? $category;

        $diagnostic->update([
            'status' => 'completed',
            'symptom_summary' => $symptomSummary,
            'title' => 'Diagnostic : système '.ucfirst($label),
        ]);

        $difficultyLabel = ucfirst($difficulty);

        return "**Rapport de diagnostic terminé**\n\n"
            ."**Causes possibles :** {$kb['causes']}\n\n"
            ."**Difficulté estimée de réparation :** {$difficultyLabel}\n\n"
            ."**Fourchette de prix estimée :** {$priceMin} MAD – {$priceMax} MAD\n\n"
            ."_Ceci est une estimation préliminaire assistée par IA. Prenez rendez-vous avec nos experts pour un diagnostic précis._";
    }

    protected function storeMessage(Diagnostic $diagnostic, string $role, string $content, array $metadata = []): ChatMessage
    {
        return $diagnostic->chatMessages()->create([
            'role' => $role,
            'content' => $content,
            'metadata' => $metadata ?: null,
        ]);
    }
}

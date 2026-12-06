{{-- Fil d'étapes du paiement. $current : 1 à 4. --}}
<x-stepper :labels="[__('Formule'), __('Pays et moyen de paiement'), __('Paiement'), __('Vérification')]" :current="$current" :label="__('Étapes du paiement')" />

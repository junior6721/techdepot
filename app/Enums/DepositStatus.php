<?php

namespace App\Enums;

use BackedEnum;

enum DepositStatus: string
{
    case DEPOSE = 'depose';
    case A_DIAGNOSTIQUER = 'a_diagnostiquer';
    case DIAGNOSTIC = 'diagnostic';
    case EN_REPARATION = 'en_reparation';
    case PRET_A_RECUPERER = 'pret_a_recuperer';
    case REPARATION_TERMINEE = 'reparation_terminee';
    case DEVIS_EN_ATTENTE = 'devis_en_attente';
    case RESTITUTION_EN_COURS = 'restitution_en_cours';
    case RESTITUE = 'restitue';
    case ANNULE = 'annule';

    public function label(): string
    {
        return match ($this) {
            self::DEPOSE => 'Déposé',
            self::A_DIAGNOSTIQUER => 'À diagnostiquer',
            self::DIAGNOSTIC => 'Diagnostiqué',
            self::EN_REPARATION => 'En réparation',
            self::PRET_A_RECUPERER => 'Prêt à récupérer',
            self::REPARATION_TERMINEE => 'Réparation terminée',
            self::DEVIS_EN_ATTENTE => 'Devis en attente',
            self::RESTITUTION_EN_COURS => 'Restitution en cours',
            self::RESTITUE => 'Rendu',
            self::ANNULE => 'Annulé',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::DEPOSE => 'primary',
            self::A_DIAGNOSTIQUER => 'orange',
            self::DIAGNOSTIC => 'orange',
            self::EN_REPARATION => 'purple',
            self::PRET_A_RECUPERER => 'green',
            self::REPARATION_TERMINEE => 'blue',
            self::DEVIS_EN_ATTENTE => 'warning',
            self::RESTITUTION_EN_COURS => 'info',
            self::RESTITUE => 'success',
            self::ANNULE => 'danger',
        };
    }
}
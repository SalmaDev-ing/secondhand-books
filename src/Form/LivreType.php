<?php
namespace App\Form;

use App\Entity\Categorie;
use App\Entity\Livre;
use App\Enum\Etat;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\{DateType, EnumType, MoneyType};
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class LivreType extends AbstractType
{
    public function buildForm(FormBuilderInterface $b, array $o): void
    {
        $b->add('titre')
          ->add('categorie', EntityType::class, ['class' => Categorie::class, 'choice_label' => 'libelle'])
          ->add('etat', EnumType::class, ['class' => Etat::class, 'label' => 'État', 'choice_label' => fn (Etat $e) => $e->label()])
          ->add('prix', MoneyType::class, ['currency' => 'MAD', 'input' => 'string'])
          ->add('dateImpression', DateType::class, ['widget' => 'single_text', 'input' => 'datetime_immutable', 'label' => 'Date d’impression']);
    }

    public function configureOptions(OptionsResolver $r): void { $r->setDefaults(['data_class' => Livre::class]); }
}

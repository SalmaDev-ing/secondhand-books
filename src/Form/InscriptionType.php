<?php
namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\{EmailType, PasswordType, TelType};
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;

class InscriptionType extends AbstractType
{
    public function buildForm(FormBuilderInterface $b, array $o): void
    {
        $b->add('prenom', null, ['label' => 'Prénom'])->add('nom')
          ->add('email', EmailType::class)->add('telephone', TelType::class, ['label' => 'Téléphone'])
          ->add('motDePasse', PasswordType::class, ['mapped' => false, 'constraints' => [new Assert\NotBlank(), new Assert\Length(min: 8)]]);
    }

    public function configureOptions(OptionsResolver $r): void { $r->setDefaults(['data_class' => User::class]); }
}

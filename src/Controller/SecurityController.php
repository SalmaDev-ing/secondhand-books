<?php
namespace App\Controller;

use App\Entity\User;
use App\Form\InscriptionType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\{Request, Response};
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

class SecurityController extends AbstractController
{
    #[Route('/connexion', name: 'login')]
    public function login(AuthenticationUtils $a): Response
    {
        return $this->render('security/login.html.twig', ['email' => $a->getLastUsername(), 'error' => $a->getLastAuthenticationError()]);
    }

    #[Route('/deconnexion', name: 'logout')]
    public function logout(): never { throw new \LogicException('Géré par le pare-feu.'); }

    #[Route('/inscription', name: 'register')]
    public function register(Request $r, UserPasswordHasherInterface $h, EntityManagerInterface $em): Response
    {
        $user = new User();
        $form = $this->createForm(InscriptionType::class, $user)->handleRequest($r);
        if ($form->isSubmitted() && $form->isValid()) {
            $user->password = $h->hashPassword($user, $form->get('motDePasse')->getData());
            $em->persist($user);
            $em->flush();
            $this->addFlash('success', 'Compte créé, vous pouvez vous connecter.');
            return $this->redirectToRoute('login');
        }
        return $this->render('security/register.html.twig', ['form' => $form]);
    }
}

<?php
namespace App\Controller;

use App\Entity\{Categorie, Livre, User};
use App\Enum\Etat;
use App\Form\LivreType;
use App\Repository\LivreRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\{Request, Response};
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class LivreController extends AbstractController
{
    public function __construct(private EntityManagerInterface $em) {}

    #[Route('/', name: 'livre_index')]
    public function index(Request $r, LivreRepository $repo): Response
    {
        $f = $r->query;
        return $this->render('livre/index.html.twig', [
            'livres' => $repo->rechercher(trim($f->getString('q')), (int) $f->getString('categorie'), (int) $f->getString('vendeur'), Etat::tryFrom($f->getString('etat'))),
            'categories' => $this->em->getRepository(Categorie::class)->findAll(),
            'vendeurs' => $this->em->getRepository(User::class)->findAll(),
            'etats' => Etat::cases(),
        ]);
    }

    #[Route('/livre/{id<\d+>}', name: 'livre_show')]
    public function show(Livre $livre): Response
    {
        return $this->render('livre/show.html.twig', ['livre' => $livre]);
    }

    #[Route('/livre/nouveau', name: 'livre_new'), IsGranted('ROLE_USER')]
    public function new(Request $r): Response
    {
        $livre = new Livre();
        $livre->vendeur = $this->getUser();
        return $this->formulaire($r, $livre);
    }

    #[Route('/livre/{id<\d+>}/modifier', name: 'livre_edit'), IsGranted('ROLE_USER')]
    public function edit(Request $r, Livre $livre): Response
    {
        $this->verifierDroit($livre);
        return $this->formulaire($r, $livre);
    }

    #[Route('/livre/{id<\d+>}/{action<vendu|supprimer>}', name: 'livre_action', methods: ['POST']), IsGranted('ROLE_USER')]
    public function action(Request $r, Livre $livre, string $action): Response
    {
        $this->verifierDroit($livre);
        if (!$this->isCsrfTokenValid('livre'.$livre->id, $r->getPayload()->getString('_token'))) {
            throw $this->createAccessDeniedException();
        }
        $action === 'vendu' ? $livre->vendu = true : $this->em->remove($livre);
        $this->em->flush();
        $this->addFlash('success', $action === 'vendu' ? 'Livre marqué comme vendu.' : 'Annonce supprimée.');
        return $this->redirectToRoute('livre_index');
    }

    private function verifierDroit(Livre $livre): void
    {
        if ($livre->vendeur !== $this->getUser() && !$this->isGranted('ROLE_ADMIN')) {
            throw $this->createAccessDeniedException();
        }
    }

    private function formulaire(Request $r, Livre $livre): Response
    {
        $form = $this->createForm(LivreType::class, $livre)->handleRequest($r);
        if ($form->isSubmitted() && $form->isValid()) {
            $this->em->persist($livre);
            $this->em->flush();
            $this->addFlash('success', 'Annonce enregistrée.');
            return $this->redirectToRoute('livre_show', ['id' => $livre->id]);
        }
        return $this->render('livre/form.html.twig', ['form' => $form, 'titre' => $livre->id ? 'Modifier l’annonce' : 'Vendre un livre']);
    }
}

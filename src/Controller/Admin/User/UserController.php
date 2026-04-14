<?php

namespace App\Controller\Admin\User;


use App\Entity\User\User;
use App\Form\User\UserChangePasswordFormType;
use App\Form\User\UserCreateFormType;
use App\Form\User\UserUpdateFormType;
use Doctrine\ORM\EntityManagerInterface;
use Ramsey\Uuid\Uuid;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\IsGranted;
use App\Repository\UserRepository;
use Symfony\Component\Security\Core\Encoder\UserPasswordEncoderInterface;

class UserController extends AbstractController
{

    /**
     * @var UserRepository $userRepository
     */
    protected $userRepository;

    /**
     * @var EntityManagerInterface $entityManager
     */
    protected $entityManager;

    /**
     * @var UserPasswordEncoderInterface $passwordEncoder
     */
    private $passwordEncoder;

    /**
     * UserController constructor.
     *
     * @param UserRepository $userRepository
     * @param \Doctrine\ORM\EntityManagerInterface $entityManager
     * @param UserPasswordEncoderInterface $passwordEncoder
     */
    public function __construct(
        UserRepository $userRepository,
        EntityManagerInterface $entityManager,
        UserPasswordEncoderInterface $passwordEncoder
    ) {
        $this->userRepository = $userRepository;
        $this->entityManager = $entityManager;
        $this->passwordEncoder = $passwordEncoder;
    }

    /**
     * @Route("/users/list", name="admin_user_list")
     * @IsGranted("ROLE_SUPER_ADMIN")
     */
    public function indexAction()
    {
        $users = $this->userRepository->findAllWithBusinessLeads();

        return $this->render('admin/page/user/list.html.twig', [
          'users' => $users
        ]);
    }

    /**
     * @Route("/users/new", name="admin_user_new")
     * @IsGranted("ROLE_SUPER_ADMIN")
     */
    public function createAction(Request $request)
    {
        $user = new User();
        $form = $this->createForm(UserCreateFormType::class, $user);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $user->setUuid(Uuid::uuid4()->toString());
            $password = $this->passwordEncoder->encodePassword($user, $user->getPassword());
            $user->setPassword($password);

            $this->entityManager->persist($user);
            $this->entityManager->flush();

            $this->addFlash('success', 'User created successfully');

            return $this->redirectToRoute('admin_user_list');
        }

        return $this->render('admin/page/user/new.html.twig', [
          'form' => $form->createView()
        ]);
    }

    /**
     * @Route("/users/edit/{user}", name="admin_user_edit")
     * @IsGranted("ROLE_SUPER_ADMIN")
     */
    public function editAction(Request $request, User $user)
    {
        $form = $this->createForm(UserUpdateFormType::class, $user);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->entityManager->flush();

            $this->addFlash('success', 'User updated successful');

            return $this->redirectToRoute('admin_user_list');
        }

        return $this->render('admin/page/user/edit.html.twig', [
          'form' => $form->createView()
        ]);
    }

    /**
     * @Route("/users/password-change/{user}", name="admin_user_change_password")
     * @IsGranted("ROLE_SUPER_ADMIN")
     */
    public function changePasswordAction(Request $request, User $user)
    {
        $form = $this->createForm(UserChangePasswordFormType::class, $user);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $password = $this->passwordEncoder->encodePassword($user, $user->getPassword());
            $user->setPassword($password);

            $this->addFlash('success', 'User password updated successful');

            $this->entityManager->flush();

            return $this->redirectToRoute('admin_user_list');
        }

        return $this->render('admin/page/user/change-password.html.twig', [
          'form' => $form->createView()
        ]);
    }
}

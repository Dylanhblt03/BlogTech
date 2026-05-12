<?php

namespace App\Controller\Admin;

use App\Entity\Comment;
use App\Repository\CommentRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/comments')]
class CommentController extends AbstractController
{
    #[Route('', name: 'admin_comment_index')]
    public function index(CommentRepository $repository): Response
    {
        return $this->render('admin/comment/index.html.twig', [
            'comments' => $repository->findAll(),
        ]);
    }

    #[Route('/{id}/toggle-status', name: 'toggle_status', methods: ['PATCH'])]
    public function toggleStatus(Comment $comment, EntityManagerInterface $em): JsonResponse
    {
        $comment->setApproved(!$comment->isApproved());
        $em->flush();

        return $this->json(['approved' => $comment->isApproved()]);
    }

    #[Route('/{id}/delete', name: 'admin_comment_delete', methods: ['POST'])]
    public function delete(Comment $comment, Request $request, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete'.$comment->getId(), $request->request->get('_token'))) {
            $em->remove($comment);
            $em->flush();
        }

        return $this->redirectToRoute('admin_comment_index');
    }
}

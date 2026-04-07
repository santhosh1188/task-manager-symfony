<?php

namespace App\Controller;

use App\Entity\Task;
use App\Form\TaskType;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\TaskRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Request;


#[Route('/task')]
class TaskController extends AbstractController
{
    

    #[Route('/', name: 'app_task_index')]
public function index(Request $request, TaskRepository $taskRepository): Response
{
    $search = $request->query->get('search');
    $status = $request->query->get('status');

    $tasks = $taskRepository->findAll();

    if ($search) {
        $tasks = array_filter($tasks, function ($task) use ($search) {
            return stripos($task->getTitle(), $search) !== false;
        });
    }

    if ($status !== null && $status !== '') {
        $tasks = array_filter($tasks, function ($task) use ($status) {
            return $task->isStatus() == $status;
        });
    }

    return $this->render('task/index.html.twig', [
        'tasks' => $tasks,
    ]);
}

    #[Route('/new', name: 'app_task_new')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $task = new Task();
        $form = $this->createForm(TaskType::class, $task);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($task);
            $em->flush();

            return $this->redirectToRoute('app_task_index');
        }

        return $this->render('task/new.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_task_edit')]
    public function edit(Task $task, Request $request, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(TaskType::class, $task);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            return $this->redirectToRoute('app_task_index');
        }

        return $this->render('task/edit.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/{id}/delete', name: 'app_task_delete')]
    public function delete(Task $task, EntityManagerInterface $em): Response
    {
        $em->remove($task);
        $em->flush();

        return $this->redirectToRoute('app_task_index');
    }

    #[Route('/{id}/toggle', name: 'app_task_toggle')]
    public function toggle(Task $task, EntityManagerInterface $em): Response
    {
        $task->setStatus(!$task->isStatus());
        $em->flush();

        return $this->redirectToRoute('app_task_index');
    }

    
}
<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

use App\Repository\TaskRepository;
use App\Repository\UserRepository;
use App\Repository\CatRepository;

//Import du Serializer
use Symfony\Component\Serializer\SerializerInterface;

//Import de Request (pour récupérer les données envoyées dans le body)
use Symfony\Component\HttpFoundation\Request;

//Import de l'Entity Manager (pour utiliser les requête d'insertion, de mise à jour et de suppression)
use Doctrine\ORM\EntityManagerInterface;

//Import des Entity
use App\Entity\Task;
use App\Entity\User;
use App\Entity\Cat;

final class TaskController extends AbstractController
{
    public function __construct(private TaskRepository $taskRepository, private CatRepository $catRepository, private UserRepository $userRepository, private SerializerInterface $serializer, private EntityManagerInterface $em){}

    //Route pour récupérer toutes les tasks
    #[Route('/task', name: 'app_task',methods:['GET'])]
    public function index(): JsonResponse
    {
        $tasks = $this->taskRepository->findAll();

        //Transforme nos objet en Tableau grâce à normalize
        $data = $this->serializer->normalize($tasks, 'json', ['groups'=>'task:readAll']);

        return $this->json($data);
    }

    //Route pour enregistrer une task : method POST
    #[Route('/addtask', name: 'app_task_add',methods:['POST'])]
    public function addTask(Request $request, ): JsonResponse
    {
        //Récupérer les données envoyés dans le Body
        // -> Objet Request qui possède la méthode getContent() qui permet de récupérer les data    
        $data = $request->getContent();

        //Transformer le json obtenu en tableau pour accéder aux data grâce à decode()
        $tabData = $this->serializer->decode($data,'json');

        //Création de l'objet Task à enregistrer
        $task = new Task();
        $task->setNameTask($tabData['name_task'])
            ->setContentTask($tabData['content_task'])
            ->setDateTask(new \DateTimeImmutable($tabData['date_task']));

        //Récupérer les objets User et Cat avec les id transmi
        $user = $this->userRepository->find($tabData['user']['id']);
        $cat = $this->catRepository->find($tabData['cat']['id']);

        //Les insérer dans l'objet Task
        $task->setUser($user)->setCat($cat);

        //Entity Manager : possède les requêtes permettant l'Insertion, la Mise à jour et la Suppression de donnée
        //$em->persist($objetTask) : permet l'insertion et la mise à jour de donnée
        //$em->remove($objetTask) : permettre la suppression de la donnée
        //$em->flush() : qui va envoyer la requête à la BDD

        $this->em->persist($task);

        $this->em->flush();

        return $this->json(['message' => 'Demande effectué avec succès'],200);
    }

    //route pour mettre à jour une task
    #[Route('/uptask', name: 'app_task_update', methods: ['PUT'])]
    public function updateUser(Request $request): JsonResponse
    {
        //Récupération des données
        $data = $request->getContent();

        //Transformer les données en tableau
        $tabData = $this->serializer->decode($data, 'json');

        //Récupérer l'id de la task à mettre à jour
        $task = $this->taskRepository->find($tabData['id']);

        //Insérer les nouvelles valeurs
        $task->setDateTask(new \DateTimeImmutable($tabData['date_task']))
             ->setNameTask($tabData['name_task'])
             ->setContentTask($tabData['content_task']);
        
        //Récupérer les objets User et Cat avec les id transmi
        $user = $this->userRepository->find($tabData['user']['id']);
        $cat = $this->catRepository->find($tabData['cat']['id']);

        //Les insérer dans l'objet Task
        $task->setUser($user)->setCat($cat);
        
        //Lancer la requête
        $this->em->persist($user);
        $this->em->flush();
        return $this->json(['message' => 'Mise à jour effectué avec succès'], 200);
    }

    //Route pour supprimer une Task
    #[Route('/deltask', name: 'app_task_delete', methods: ['DELETE'])]
    public function deleteUser(Request $request): JsonResponse
    {
        //Récupération des data de la task à supprimer
        $data = $request->getContent();

        //Transformation des data en tableau
        $tabData = $this->serializer->decode($data, 'json');

        //Récupération de l'objet à Task à supprimer
        $task = $this->taskRepository->find($tabData['id']);

        //Lancement de la suppression
        $this->em->remove($task);
        $this->em->flush();
        return $this->json(['message' => 'Suppression effectué avec succès'],200);
    }
}

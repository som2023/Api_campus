<?php

namespace App\Controller;
use App\Entity\Fidele;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ManagerRegistry;
use App\Repository\FideleRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Psr\Log\LoggerInterface;
/**
 *  @Route("/api", name="api_")
 */
final class FideleController extends AbstractController
{

     private $logger;
    private $entityManager;

    // Injection des dépendances via le constructeur
    public function __construct(LoggerInterface $logger, EntityManagerInterface $entityManager)
    {
        $this->logger = $logger;
        $this->entityManager = $entityManager;
    }
     #[Route('/fidele/ajout', name: 'api_ajout', methods: ['POST'])]
    public function ajout(ManagerRegistry $doctrine, Request $request): JsonResponse
    {
        // Vérifier le content-type de la requête
        $contentType = $request->headers->get('Content-Type');
        
        // Décoder les données JSON si elles sont envoyées en raw
        $data = [];
        if (strpos($contentType, 'application/json') !== false) {
            $data = json_decode($request->getContent(), true);
        } else {
            // Pour les données form-data
            $data = $request->request->all();
        }
        
        $entityManager = $doctrine->getManager();
        $fidele = new Fidele();
        
        // Fonction pour convertir une chaîne en DateTime ou retourner null si vide/invalide
        $parseDate = function ($dateString) {
            if (empty($dateString) || $dateString === '0000-00-00' || $dateString === '0000-00-00 00:00:00') {
                return null;
            }
            
            try {
                return new \DateTime($dateString);
            } catch (\Exception $e) {
                return null;
            }
        };
        
        // Fonction pour traiter les valeurs booléennes
        $parseBoolean = function ($value) {
            if ($value === 'true' || $value === true || $value === '1' || $value === 1) {
                return true;
            }
            return false;
        };
        
        // Assignation des valeurs avec validation
        $fidele->setNom($data['nom'] ?? '');
        $fidele->setPrenom($data['prenom'] ?? '');
        $fidele->setMatricule($data['matricule'] ?? '');
        $fidele->setDatenaissance($parseDate($data['datenaissance'] ?? null));
        $fidele->setSexe($data['sexe'] ?? '');
        $fidele->setStatutmatrimonial($data['statutmatrimonial'] ?? null);
        $fidele->setEmail($data['email'] ?? null);
        $fidele->setProfession($data['profession'] ?? null);
        $fidele->setFonction($data['fonction'] ?? '');
        
        // Date d'inscription - utilise la date actuelle si non fournie
        $dateInscription = $parseDate($data['dateinscription'] ?? null);
        $fidele->setDateinscription($dateInscription ?? new \DateTime());
        
        $fidele->setGroupe($data['groupe'] ?? '');
        $fidele->setBaptemeeau($parseDate($data['baptemeeau'] ?? null));
        $fidele->setBaptemesaintesprit($parseDate($data['baptemesaintesprit'] ?? null));
        $fidele->setOrigine($data['origine'] ?? null);
        $fidele->setPremiereconfirmation($parseBoolean($data['premiereconfirmation'] ?? false));
        $fidele->setTelephone($data['telephone'] ?? '');
        $fidele->setAdresse($data['adresse'] ?? '');
        $fidele->setStatut($data['statut'] ?? 'Actif');
        $fidele->setRemarque($data['remarque'] ?? null);
        
        // GESTION DE L'IMAGE
        $image = $request->files->get('image');
        if ($image instanceof UploadedFile) {
            $filename = uniqid() . '.' . $image->guessExtension();
            $image->move($this->getParameter('kernel.project_dir') . '/public/uploads', $filename);
            $fidele->setPhoto('/uploads/' . $filename);
        } else {
            $fidele->setPhoto('');
        }
        
        $fidele->setNationalite($data['nationalite'] ?? null);
        $fidele->setQuartier($data['quartier'] ?? null);
        $fidele->setCommune($data['commune'] ?? null);
        
        $entityManager->persist($fidele);
        $entityManager->flush();
        
        return $this->json([
            'message' => 'Enregistré avec succès',
            'id' => $fidele->getMatricule()
        ], 200);
    }

    

    
    #[Route('/fidele/Lire', name: 'api_Lire', methods: ['GET'])]
    public function Lire(ManagerRegistry $doctrine): JsonResponse
    {
        $entityManager = $doctrine->getManager();
        $repository = $entityManager->getRepository(Fidele::class);
        
        // Récupérer tous les fidèles
        $fideles = $repository->findAll();
        
        // Formater les données pour l'API
        $formattedFideles = array_map(function($fidele) {
            // Fonction pour formater les dates en string ou retourner null
            $formatDate = function($date) {
                if ($date instanceof \DateTimeInterface) {
                    return $date->format('Y-m-d H:i:s');
                }
                return null;
            };
            
            return [
                'nom' => $fidele->getNom(),
                'prenom' => $fidele->getPrenom(),
                'matricule' => $fidele->getMatricule(),
                'datenaissance' => $formatDate($fidele->getDatenaissance()),
                'sexe' => $fidele->getSexe(),
                'statutmatrimonial' => $fidele->getStatutmatrimonial(),
                'email' => $fidele->getEmail(),
                'profession' => $fidele->getProfession(),
                'fonction' => $fidele->getFonction(),
                'dateInscription' => $formatDate($fidele->getDateinscription()),
                'groupe' => $fidele->getGroupe(),
                'baptemeeau' => $formatDate($fidele->getBaptemeeau()),
                'baptemesaintesprit' => $formatDate($fidele->getBaptemesaintesprit()),
                'origine' => $fidele->getOrigine(),
                'premiereconfirmation' => $fidele->getPremiereconfirmation(),
                'telephone' => $fidele->getTelephone(),
                'adresse' => $fidele->getAdresse(),
                'statut' => $fidele->getStatut(),
                'remarque' => $fidele->getRemarque(),
                'image' => $fidele->getPhoto(),
                'nationalite' => $fidele->getNationalite(),
                'quartier' => $fidele->getQuartier(),
                'commune' => $fidele->getCommune()
            ];
        }, $fideles);
        
        return $this->json($formattedFideles, 200);
    }
  #[Route('/rechercher/matricule/{matricule}', name: 'api_rechercher_matricule', methods: ['GET'])]
public function rechercherParMatricule(string $matricule, ManagerRegistry $doctrine): JsonResponse
{
    try {
        $entityManager = $doctrine->getManager();
        $repository = $entityManager->getRepository(Fidele::class);
        
        // Rechercher par matricule
        $fidele = $repository->findOneBy(['matricule' => $matricule]);
        
        if (!$fidele) {
            return $this->json(['error' => 'Fidèle non trouvé'], 404);
        }
        
        // Utiliser EXACTEMENT le même formatage que votre méthode Lire()
        $formatDate = function($date) {
            if ($date instanceof \DateTimeInterface) {
                return $date->format('Y-m-d H:i:s');
            }
            return null;
        };
        
        // Même structure que votre méthode Lire()
        $formattedFidele = [
            'nom' => $fidele->getNom(),
            'prenom' => $fidele->getPrenom(),
            'matricule' => $fidele->getMatricule(),
            'datenaissance' => $formatDate($fidele->getDatenaissance()),
            'sexe' => $fidele->getSexe(),
            'statutmatrimonial' => $fidele->getStatutmatrimonial(),
            'email' => $fidele->getEmail(),
            'profession' => $fidele->getProfession(),
            'fonction' => $fidele->getFonction(),
            'dateInscription' => $formatDate($fidele->getDateinscription()),
            'groupe' => $fidele->getGroupe(),
            'baptemeeau' => $formatDate($fidele->getBaptemeeau()),
            'baptemesaintesprit' => $formatDate($fidele->getBaptemesaintesprit()),
            'origine' => $fidele->getOrigine(),
            'premiereconfirmation' => $fidele->getPremiereconfirmation(),
            'telephone' => $fidele->getTelephone(),
            'adresse' => $fidele->getAdresse(),
            'statut' => $fidele->getStatut(),
            'remarque' => $fidele->getRemarque(),
            'image' => $fidele->getPhoto(), // Même nom de champ que votre méthode Lire()
            'nationalite' => $fidele->getNationalite(),
            'quartier' => $fidele->getQuartier(),
            'commune' => $fidele->getCommune()
        ];
        
        return $this->json($formattedFidele, 200);
        
    } catch (\Exception $e) {
        return $this->json([
            'error' => 'Erreur serveur',
            'message' => $e->getMessage()
        ], 500);
    }
}
// src/Controller/FideleController.php

#[Route('/rechercher/nom', name: 'api_rechercher_nom', methods: ['GET'])]
public function rechercherParNom(Request $request, EntityManagerInterface $entityManager): JsonResponse
{
    $nom = $request->query->get('nom');
    $prenom = $request->query->get('prenom');

    // Validation des paramètres
    if (!$nom && !$prenom) {
        return new JsonResponse(['error' => 'Le nom ou le prénom est requis'], 400);
    }

    // Construction de la requête avec filtres
    $qb = $entityManager->createQueryBuilder();
    $qb->select('f')
       ->from('App\Entity\Fidele', 'f');

    if ($nom) {
        $qb->andWhere('LOWER(f.nom) LIKE LOWER(:nom)')
           ->setParameter('nom', '%' . $nom . '%');
    }

    if ($prenom) {
        $qb->andWhere('LOWER(f.prenom) LIKE LOWER(:prenom)')
           ->setParameter('prenom', '%' . $prenom . '%');
    }

    $fideles = $qb->getQuery()->getResult();

    if (empty($fideles)) {
        return new JsonResponse(['message' => 'Aucun fidèle trouvé'], 404);
    }

    // Transformation des résultats en tableau
    $resultats = [];
    foreach ($fideles as $fidele) {
        $resultats[] = [
            'matricule' => $fidele->getMatricule(),
            'nom' => $fidele->getNom(),
            'prenom' => $fidele->getPrenom(),
            'email' => $fidele->getEmail(),
            'telephone' => $fidele->getTelephone(),
            'datenaissance' => $fidele->getDatenaissance() ? $fidele->getDatenaissance()->format('Y-m-d') : null,
            'sexe' => $fidele->getSexe(),
            'statutmatrimonial' => $fidele->getStatutmatrimonial(),
            'profession' => $fidele->getProfession(),
            'fonction' => $fidele->getFonction(),
            'adresse' => $fidele->getAdresse(),
            'quartier' => $fidele->getQuartier(),
            'commune' => $fidele->getCommune(),
            'nationalite' => $fidele->getNationalite(),
            'origine' => $fidele->getOrigine(),
            'groupe' => $fidele->getGroupe(),
            'baptemeeau' => $fidele->getBaptemeeau() ? $fidele->getBaptemeeau()->format('Y-m-d') : null,
            'baptemesaintesprit' => $fidele->getBaptemesaintesprit() ? $fidele->getBaptemesaintesprit()->format('Y-m-d') : null,
            'statut' => $fidele->getStatut(),
            'dateInscription' => $fidele->getDateinscription() ? $fidele->getDateinscription()->format('Y-m-d') : null,
            'remarque' => $fidele->getRemarque(),
            'imageUrl' => $fidele->getPhoto() ? '/uploads/photos/' . $fidele->getPhoto() : null
        ];
    }

    return new JsonResponse($resultats);
}
#[Route('/fidele/modifier/{matricule}', name: 'api_modifier', methods: ['PUT', 'POST'])]
public function modifier(
    Request $request, 
    string $matricule, 
    FideleRepository $fideleRepository,
    EntityManagerInterface $entityManager
): JsonResponse {
    
    try {
        $fidele = $fideleRepository->findOneBy(['matricule' => $matricule]);
        if (!$fidele) {
            return $this->json(['status' => 'error', 'message' => 'Fidèle non trouvé'], 404);
        }

        // Gestion des données
        $data = $request->request->all();
        
        // Gestion de l'image
        $uploadedFile = $request->files->get('image');

        if ($uploadedFile && $uploadedFile instanceof UploadedFile) {
            try {
                // Supprimer l'ancienne image si elle existe
                $oldPhoto = $fidele->getPhoto();
                if ($oldPhoto && file_exists($this->getParameter('kernel.project_dir') . '/public' . $oldPhoto)) {
                    unlink($this->getParameter('kernel.project_dir') . '/public' . $oldPhoto);
                }

                // Générer un nom de fichier sécurisé
                $originalFilename = pathinfo($uploadedFile->getClientOriginalName(), PATHINFO_FILENAME);
                $safeFilename = preg_replace('/[^a-zA-Z0-9_-]/', '_', $originalFilename);
                $safeFilename = strtolower($safeFilename);
                $newFilename = $safeFilename . '_' . uniqid() . '.' . $uploadedFile->guessExtension();
                
                $uploadDirectory = $this->getParameter('kernel.project_dir') . '/public/uploads';
                if (!is_dir($uploadDirectory)) {
                    mkdir($uploadDirectory, 0755, true);
                }
                
                // Déplacer le fichier
                $uploadedFile->move($uploadDirectory, $newFilename);
                $photoPath = '/uploads/' . $newFilename;
                $fidele->setPhoto($photoPath);
                
            } catch (\Exception $e) {
                throw new \Exception("Erreur lors de l'upload de l'image: " . $e->getMessage());
            }
        } else {
            // Conserver l'image existante seulement si pas de nouvelle image
            if (isset($data['photo']) && !empty($data['photo'])) {
                $fidele->setPhoto($data['photo']);
            }
        }

        // Fonction pour parser les dates
        $parseDate = function ($dateString) {
            if (empty($dateString) || $dateString === '0000-00-00' || $dateString === '0000-00-00 00:00:00') {
                return null;
            }
            try {
                return new \DateTime($dateString);
            } catch (\Exception $e) {
                return null;
            }
        };

        // Mettre à jour les champs textuels
        $champs = [
            'nom', 'prenom', 'email', 'telephone', 'adresse', 
            'groupe', 'statut', 'profession', 'fonction', 'sexe', 
            'statutmatrimonial', 'nationalite', 'quartier', 'commune', 
            'origine', 'remarque'
        ];
        
        foreach ($champs as $champ) {
            if (isset($data[$champ])) {
                $setter = 'set' . ucfirst($champ);
                if (method_exists($fidele, $setter)) {
                    $fidele->$setter($data[$champ]);
                }
            }
        }

        // Date de naissance
        if (isset($data['datenaissance'])) {
            $dateNaissance = $parseDate($data['datenaissance']);
            if ($dateNaissance) {
                $fidele->setDatenaissance($dateNaissance);
            }
        }

        // Sauvegarder
        $entityManager->flush();

        return $this->json([
            'status' => 'success',
            'message' => 'Fidèle modifié avec succès',
            'data' => [
                'matricule' => $fidele->getMatricule(),
                'nom' => $fidele->getNom(),
                'prenom' => $fidele->getPrenom(),
                'email' => $fidele->getEmail(),
                'photo' => $fidele->getPhoto()
            ]
        ]);

    } catch (\Exception $e) {
        return $this->json([
            'status' => 'error', 
            'message' => 'Erreur lors de la modification: ' . $e->getMessage()
        ], 500);
    }
}
#[Route('/fidele/supprimer/{matricule}', name: 'api_supprimer', methods: ['DELETE'])]
    public function supprimer(string $matricule, EntityManagerInterface $entityManager): JsonResponse
    {
        try {
            // Rechercher le fidèle par matricule
            $fidele = $entityManager->getRepository(Fidele::class)->findOneBy(['matricule' => $matricule]);
            
            if (!$fidele) {
                return $this->json([
                    'success' => false,
                    'message' => 'Fidèle non trouvé'
                ], 404);
            }
            
            // Supprimer le fidèle
            $entityManager->remove($fidele);
            $entityManager->flush();
            
            return $this->json([
                'success' => true,
                'message' => 'Fidèle supprimé avec succès'
            ]);
            
        } catch (\Exception $e) {
            return $this->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression: ' . $e->getMessage()
            ], 500);
        }
    }

}
<?php

namespace App\DataFixtures;

use App\Entity\Categorie;
use App\Entity\Materiel;
use App\Entity\User;
use App\Entity\Pret;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(
        private UserPasswordHasherInterface $passwordHasher
    ) {
    }

    public function load(ObjectManager $manager): void
    {
        
        $informatique = new Categorie();
        $informatique->setNom('informatique');

        $audiovisuel = new Categorie();
        $audiovisuel->setNom('audiovisuel');

        $electronique = new Categorie();
        $electronique->setNom('electronique');

        $livre = new Categorie();
        $livre->setNom('livre');

        $categories = [
            $informatique,
            $audiovisuel,
            $electronique,
            $livre
        ];

        foreach ($categories as $categorie) {
            $manager->persist($categorie);
        }

        // Création des matériels
        $materiels = [
            [
                'nom' => 'Ordinateur portable',
                'reference' => 'MAT-0001',
                'description' => 'Ordinateur portable pour les cours',
                'date' => new \DateTimeImmutable('2025-01-15'),
                'categorie' => $informatique
            ],
            [
                'nom' => 'Souris sans fil',
                'reference' => 'MAT-0002',
                'description' => null,
                'date' => new \DateTimeImmutable('2025-02-10'),
                'categorie' => $informatique
            ],
            [
                'nom' => 'Clavier',
                'reference' => 'MAT-0003',
                'description' => 'Clavier USB',
                'date' => null,
                'categorie' => $informatique
            ],
            [
                'nom' => 'Vidéoprojecteur',
                'reference' => 'MAT-0004',
                'description' => 'Vidéoprojecteur de salle',
                'date' => new \DateTimeImmutable('2024-09-01'),
                'categorie' => $audiovisuel
            ],
            [
                'nom' => 'Appareil photo',
                'reference' => 'MAT-0005',
                'description' => null,
                'date' => null,
                'categorie' => $audiovisuel
            ],
            [
                'nom' => 'Kits Arduino',
                'reference' => 'MAT-0006',
                'description' => null,
                'date' => new \DateTimeImmutable('2025-03-20'),
                'categorie' => $electronique
            ],
            [
                'nom' => 'Outils d assemblage',
                'reference' => 'MAT-0007',
                'description' => 'pince, fer à souder',
                'date' => null,
                'categorie' => $electronique
            ],
            [
                'nom' => 'Instrument de test',
                'reference' => 'MAT-0008',
                'description' => 'multimètre',
                'date' => new \DateTimeImmutable('2025-04-12'),
                'categorie' => $electronique
            ],
            [
                'nom' => 'TP info',
                'reference' => 'MAT-0009',
                'description' => null,
                'date' => new \DateTimeImmutable('2024-08-25'),
                'categorie' => $livre
            ],
            [
                'nom' => 'histoire de l info',
                'reference' => 'MAT-0010',
                'description' => null,
                'date' => null,
                'categorie' => $livre
            ]
        ];
        $materielsCrees = [];
        foreach ($materiels as $donnees) {
            $materiel = new Materiel();

            $materiel->setNom($donnees['nom']);
            $materiel->setReference($donnees['reference']);
            $materiel->setDescription($donnees['description']);
            $materiel->setDateAchat($donnees['date']);
            $materiel->setCategorie($donnees['categorie']);

            $manager->persist($materiel);
            $materielsCrees[$donnees['reference']] = $materiel;
        }

     
        $utilisateurs = [
            [
                'email' => 'admin@gestmat.fr',
                'roles' => ['ROLE_ADMIN']
            ],
            [
                'email' => 'gestion@gestmat.fr',
                'roles' => ['ROLE_GESTIONNAIRE']
            ],
            [
                'email' => 'eleve@gestmat.fr',
                'roles' => []
            ],
            [
                'email' => 'eleve2@gestmat.fr',
                'roles' => []
            ]
        ];
        $utilisateursCrees = [];
        foreach ($utilisateurs as $donnees) {
            $user = new User();

            $user->setEmail($donnees['email']);
            $user->setRoles($donnees['roles']);
            $user->setPassword(
                $this->passwordHasher->hashPassword($user, 'motdepasse')
            );

            $manager->persist($user);
            $utilisateursCrees[$donnees['email']] = $user;
        }

            $pret1 = new Pret();
            $pret1->setMateriel($materielsCrees['MAT-0001']);
            $pret1->setEmprunteur($utilisateursCrees['eleve@gestmat.fr']);
            $pret1->setDateDebut(new \DateTimeImmutable('-10 days'));
            $pret1->setDateRetourPrevue(new \DateTimeImmutable('-5 days'));
            $pret1->setDateRetour(new \DateTimeImmutable('-4 days'));

            $manager->persist($pret1);


            $pret2 = new Pret();
            $pret2->setMateriel($materielsCrees['MAT-0002']);
            $pret2->setEmprunteur($utilisateursCrees['eleve2@gestmat.fr']);
            $pret2->setDateDebut(new \DateTimeImmutable('-2 days'));
            $pret2->setDateRetourPrevue(new \DateTimeImmutable('+5 days'));

            $manager->persist($pret2);


            $pret3 = new Pret();
            $pret3->setMateriel($materielsCrees['MAT-0003']);
            $pret3->setEmprunteur($utilisateursCrees['eleve@gestmat.fr']);
            $pret3->setDateDebut(new \DateTimeImmutable('-8 days'));
            $pret3->setDateRetourPrevue(new \DateTimeImmutable('-2 days'));

            $manager->persist($pret3);

            $manager->flush();
    }
}

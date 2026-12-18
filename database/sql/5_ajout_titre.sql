use gsb;

/* Partie 2 : ajout du champ titre dans la table frais */
alter table frais add titre varchar(50);

/* Utilisateur de l'application */
create user if not exists 'usersio'@'localhost' identified by 'sio';
grant all privileges on gsb.* to 'usersio'@'localhost';
flush privileges;

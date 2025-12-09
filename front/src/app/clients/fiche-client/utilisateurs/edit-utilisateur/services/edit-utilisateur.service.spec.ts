import { TestBed } from '@angular/core/testing';

import { EditUtilisateurService } from './edit-utilisateur.service';

describe('EditUtilisateurService', () => {
  let service: EditUtilisateurService;

  beforeEach(() => {
    TestBed.configureTestingModule({});
    service = TestBed.inject(EditUtilisateurService);
  });

  it('should be created', () => {
    expect(service).toBeTruthy();
  });
});

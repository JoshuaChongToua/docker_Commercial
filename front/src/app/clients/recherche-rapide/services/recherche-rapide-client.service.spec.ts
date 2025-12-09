import { TestBed } from '@angular/core/testing';

import { RechercheRapideClientService } from './recherche-rapide-client.service';

describe('RechercheRapideClientService', () => {
  let service: RechercheRapideClientService;

  beforeEach(() => {
    TestBed.configureTestingModule({});
    service = TestBed.inject(RechercheRapideClientService);
  });

  it('should be created', () => {
    expect(service).toBeTruthy();
  });
});

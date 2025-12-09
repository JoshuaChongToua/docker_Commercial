import { TestBed } from '@angular/core/testing';

import { FicheProspectService } from './fiche-prospect.service';

describe('FicheProspectService', () => {
  let service: FicheProspectService;

  beforeEach(() => {
    TestBed.configureTestingModule({});
    service = TestBed.inject(FicheProspectService);
  });

  it('should be created', () => {
    expect(service).toBeTruthy();
  });
});

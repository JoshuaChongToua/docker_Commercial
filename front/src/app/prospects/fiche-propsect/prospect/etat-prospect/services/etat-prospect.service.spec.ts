import { TestBed } from '@angular/core/testing';

import { EtatProspectService } from './etat-prospect.service';

describe('EtatProspectService', () => {
  let service: EtatProspectService;

  beforeEach(() => {
    TestBed.configureTestingModule({});
    service = TestBed.inject(EtatProspectService);
  });

  it('should be created', () => {
    expect(service).toBeTruthy();
  });
});

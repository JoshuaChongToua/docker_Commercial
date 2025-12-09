import { TestBed } from '@angular/core/testing';

import { OffreEnCoursService } from './offre-en-cours.service';

describe('OffreEnCoursService', () => {
  let service: OffreEnCoursService;

  beforeEach(() => {
    TestBed.configureTestingModule({});
    service = TestBed.inject(OffreEnCoursService);
  });

  it('should be created', () => {
    expect(service).toBeTruthy();
  });
});

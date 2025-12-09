import { TestBed } from '@angular/core/testing';

import { CompteEtudeService } from './compte-etude.service';

describe('CompteEtudeService', () => {
  let service: CompteEtudeService;

  beforeEach(() => {
    TestBed.configureTestingModule({});
    service = TestBed.inject(CompteEtudeService);
  });

  it('should be created', () => {
    expect(service).toBeTruthy();
  });
});

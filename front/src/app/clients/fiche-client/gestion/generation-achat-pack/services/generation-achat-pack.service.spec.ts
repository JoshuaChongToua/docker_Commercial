import { TestBed } from '@angular/core/testing';

import { GenerationAchatPackService } from './generation-achat-pack.service';

describe('GenerationAchatPackService', () => {
  let service: GenerationAchatPackService;

  beforeEach(() => {
    TestBed.configureTestingModule({});
    service = TestBed.inject(GenerationAchatPackService);
  });

  it('should be created', () => {
    expect(service).toBeTruthy();
  });
});
